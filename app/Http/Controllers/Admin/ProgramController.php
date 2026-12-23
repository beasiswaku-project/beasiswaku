<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisPersyaratan;
use App\Enums\StatusProgram;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramRequest;
use App\Http\Requests\Admin\StatusProgramRequest;
use App\Models\Jenjang;
use App\Models\Kategori;
use App\Models\KonfigurasiPenilaian;
use App\Models\LogAktivitas;
use App\Models\Penyedia;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramController extends Controller
{
    /**
     * Display every program, drafts included, searchable and filterable.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $filter = $request->only(['penyedia', 'kategori', 'jenjang', 'status']);

        $program = Program::query()
            ->with(['penyedia', 'kategori', 'jenjang'])
            ->withCount('pendaftaran')
            ->search($search)
            ->filter($filter)
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.program.index', [
            'program' => $program,
            'search' => $search,
            'filter' => $filter,
            'semuaPenyedia' => Penyedia::query()->orderBy('nama_penyedia')->get(['id', 'nama_penyedia']),
            ...$this->pilihan(),
        ]);
    }

    /**
     * Store a new program as a draft linked to the newest scoring configuration.
     */
    public function store(ProgramRequest $request): RedirectResponse
    {
        $program = new Program($request->validated());
        $program->konfigurasi()->associate(KonfigurasiPenilaian::versiTerbaru($request->user()));
        $program->save();

        return to_route('admin.program.show', $program)
            ->with('success', "Program \"{$program->judul}\" berhasil dibuat sebagai draf.");
    }

    /**
     * Display a program with its registration count.
     */
    public function show(Program $program): View
    {
        $program->load(['penyedia', 'kategori', 'jenjang', 'konfigurasi', 'persyaratan'])->loadCount('pendaftaran');

        return view('admin.program.show', [
            'program' => $program,
            'daftarJenisPersyaratan' => JenisPersyaratan::cases(),
            'programSumber' => Program::query()->whereKeyNot($program->id)->has('persyaratan')->orderBy('judul')->get(['id', 'judul']),
            ...$this->pilihan($program->penyedia_id),
        ]);
    }

    /**
     * Update the program's data.
     */
    public function update(ProgramRequest $request, Program $program): RedirectResponse
    {
        $program->update($request->validated());

        return back()->with('success', "Program \"{$program->judul}\" berhasil diperbarui.");
    }

    /**
     * Change the program's status (draft, open, closed, finished).
     */
    public function status(StatusProgramRequest $request, Program $program): RedirectResponse
    {
        $statusLama = $program->status;

        $program->status = $request->enum('status', StatusProgram::class);
        $program->save();

        if ($statusLama !== $program->status) {
            LogAktivitas::catat($request->user(), 'program.ubah_status', $program, ['status' => $statusLama->value], ['status' => $program->status->value]);
        }

        return back()->with('success', "Status program diubah menjadi {$program->status->label()}.");
    }

    /**
     * Copy a program and its requirements into a new draft.
     */
    public function duplikat(Request $request, Program $program): RedirectResponse
    {
        if (! $program->penyedia->is_active) {
            return back()->with('error', 'Program tidak dapat diduplikat karena penyedianya nonaktif.');
        }

        $salinan = DB::transaction(function () use ($request, $program): Program {
            $salinan = $program->replicate(['status']);
            $salinan->judul = Str::limit($program->judul, 190, '').' (salinan)';
            $salinan->status = StatusProgram::Draft;
            $salinan->konfigurasi()->associate(KonfigurasiPenilaian::versiTerbaru($request->user()));
            $salinan->save();

            foreach ($program->persyaratan as $persyaratan) {
                $salinan->persyaratan()->create($persyaratan->only(['jenis', 'nilai', 'wajib']));
            }

            return $salinan;
        });

        return to_route('admin.program.show', $salinan)
            ->with('success', 'Program diduplikat sebagai draf. Periksa tanggal buka dan deadline sebelum dibuka.');
    }

    /**
     * Delete the program when nobody has registered for it.
     */
    public function destroy(Program $program): RedirectResponse
    {
        if (! $program->isDeletable()) {
            return back()->with('error', "Program \"{$program->judul}\" tidak dapat dihapus karena sudah memiliki pendaftar.");
        }

        $program->delete();

        return to_route('admin.program.index')
            ->with('success', "Program \"{$program->judul}\" berhasil dihapus.");
    }

    /**
     * Options for the program form and filters.
     *
     * @return array<string, mixed>
     */
    private function pilihan(?int $penyediaSaatIni = null): array
    {
        return [
            'daftarPenyedia' => Penyedia::query()
                ->where(fn ($query) => $query->where('is_active', true)->orWhere('id', $penyediaSaatIni))
                ->orderBy('nama_penyedia')->get(['id', 'nama_penyedia']),
            'daftarKategori' => Kategori::query()->orderBy('nama_kategori')->get(['id', 'nama_kategori']),
            'daftarJenjang' => Jenjang::query()->orderBy('nama_jenjang')->get(['id', 'nama_jenjang']),
            'daftarStatus' => StatusProgram::cases(),
        ];
    }
}
