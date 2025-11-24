<?php

namespace App\Http\Controllers;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::all();
        return view("admin.movie.index", compact("movies"));
    }

    public function chart()
    {
        $filmActive = Movie::where('actived', 1)->count();

        $filmNonActive = Movie::where('actived',0)->count();
        $data = [$filmActive,$filmNonActive];
        return response()->json([
            'data'=> $data
        ]);
    }

    public function home()
    {
        $movies = Movie::where('actived', 1)->get();
        return view('home', compact('movies'));
    }

    public function homeMovies()
    {
        $movies = Movie::where('actived', 1)->get();
        return view('movies.all', compact('movies')); // Sesuaikan dengan view yang ada
    }


    public function movieSchedule($movie_id)
    {
        // Ambil data movie beserta relasi schedules dan cinema-nya
        $movie = Movie::with(['schedules.cinema'])->findOrFail($movie_id);

        return view('schedules.detail', compact('movie'));
    }


    public function datatables()
    {
        $movies = Movie::query();

        return Datatables::of($movies)
            ->addIndexColumn()
            ->addColumn('poster_img', function ($movie) {
                $url = asset('storage/' . $movie->poster);
                return '<img src="' . $url . '" width="70">';
            })
            ->addColumn('actived_badge', function ($movie) {
                if ($movie->actived) {
                    return '<span class="badge bg-success">Aktif</span>';
                } else {
                    return '<span class="badge bg-danger">Non-Aktif</span>';
                }
            })
            ->addColumn('action', function ($movie) {
                $btnDetail = '<button class="btn btn-secondary me-2" onclick="showModal(' . $movie->id . ')">Detail</button>';
                $btnEdit = '<a href="' . route('admin.movies.edit', $movie->id) . '" class="btn btn-primary me-2">Edit</a>';

                $btnDelete = '<form action="' . route('admin.movies.delete', $movie->id) . '" method="POST" style="display:inline">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger me-2" onclick="return confirm(\'Yakin mau hapus data ini?\')">Hapus</button>
            </form>';

                $btnNonAktif = '';
                if ($movie->actived) {
                    $btnNonAktif = '<form action="' . route('admin.movies.nonaktif', $movie->id) . '" method="POST" style="display:inline" class="me-2">
                    ' . csrf_field() . method_field('PUT') . '
                    <button type="submit" class="btn btn-warning">Non-aktif</button>
                </form>';
                }

                return '<div class="d-flex">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
            })
            ->rawColumns(['poster_img', 'actived_badge', 'action'])
            ->make(true);
    }


    public function getDetail($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        return response()->json($movie);
    }
    public function create()
    {
        return view("admin.movie.create");
    }

    public function store(Request $request)
    {
        // Debug untuk melihat data yang dikirim
        // dd($request->all());

        $request->validate([
            "title" => "required",
            "duration" => "required|integer",
            "genre" => "required",
            "director" => "required",
            "age_rating" => "required|integer",
            "poster" => "required|mimes:jpg,jpeg,png,svg,webp",
            "description" => "required|min:10",
        ], [
            "title.required" => "judul film harus di isi",
            "duration.required" => "Durasi film harus diisi",
            "duration.integer" => "Durasi harus berupa angka",
            "genre.required" => "genre harus diisi",
            "director.required" => "sutradara harus diisi",
            "age_rating.required" => "Usia minimal harus diisi",
            "age_rating.integer" => "Usia minimal harus berupa angka",
            "poster.required" => "poster harus diisi",
            "poster.mimes" => "poster harus berupa JPG/JPEG/PNG/SVG/WEBP",
            "description.required" => "sinopsis harus diisi",
            "description.min" => "sinopsis harus diisi minimal 10 karakter",
        ]);

        try {
            // Upload poster
            $poster = $request->file('poster');
            $namaFile = Str::random(10) . '-poster.' . $poster->getClientOriginalExtension();
            $path = $poster->storeAs('poster', $namaFile, 'public');

            // Create movie
            $createData = Movie::create([
                'title' => $request->title,
                'duration' => $request->duration,
                'genre' => $request->genre,
                'director' => $request->director,
                'age_rating' => $request->age_rating,
                'poster' => $path,
                'description' => $request->description,
                'actived' => 1
            ]);

            if ($createData) {
                return redirect()->route('admin.movies.index')->with('success', 'berhasil menambahkan data');
            } else {
                return redirect()->back()->with('error', 'gagal silahkan coba lagi');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required|integer',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|integer',
            'poster' => 'mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10',
        ]);

        $movie = Movie::find($id);

        if ($request->hasFile('poster')) {
            // Hapus poster lama
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }

            // Upload poster baru
            $file = $request->file('poster');
            $fileName = 'poster-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('poster', $fileName, 'public');
        }

        $updateData = $movie->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $request->hasFile('poster') ? $path : $movie->poster,
            'description' => $request->description,
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil memperbarui detail');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    public function destroy($id)
    {
        // Cek apakah movie memiliki schedule
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules > 0) {
            return redirect()->route('admin.movies.index')->with('error', 'Tidak dapat menghapus film karena memiliki jadwal tayang');
        }

        $movie = Movie::findOrFail($id);

        // Hapus poster dari storage
        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }

        // Hapus movie
        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'Data berhasil dihapus');
    }




    public function trash()
    {
        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id)
    {
        Movie::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('admin.movies.trash')->with('success', 'Data film berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);

        if (!$movie) {
            return redirect()->route('admin.movies.trash')
                ->with('error', 'Data tidak ditemukan.');
        }

        // Hapus file poster dari storage (jika masih ada)
        if ($movie->poster && \Storage::disk('public')->exists($movie->poster)) {
            \Storage::disk('public')->delete($movie->poster);
        }

        // Hapus permanen data film
        $movie->forceDelete();

        return redirect()->route('admin.movies.trash')
            ->with('success', 'Data film berhasil dihapus permanen');
    }




    public function export()
    {
        $filename = "data-film.xlsx";
        return Excel::download(new MovieExport, $filename);
    }
}


