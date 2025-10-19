<?php

namespace App\Http\Controllers;

use App\Models\IdCard;
use App\Models\students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Illuminate\Support\Facades\DB;

class IdCardGeneratorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    function index()
    {
        $batchs = students::select('Batch')->orderByDesc('Batch')->whereStatus(true)->groupBy('Batch')->get();
        $cards = IdCard::with('user')->orderByDesc('id')->paginate(10);
        return view('Admin.id-card.index', compact('batchs', 'cards'));
    }

    function generate(Request $request)
    {
        $data = $request->validate([
            'batch' => 'required|numeric|digits:4'
        ]);
        $path = $request->post('batch') . '_' . time();
        $batchs = students::select('Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath')->orderByDesc('Batch')->whereStatus(true)->where('Batch', '=', $request->post('batch'))->get();
        foreach ($batchs as $student) {
            $snappy = App::make('snappy.image');
            $html = view('Admin.id-card.generator', compact('student'))->render();
            $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
            $nameImage = $idCardName . '.jpg';
            $snappy->generateFromHtml($html, public_path('idcard/' . $path . '/') . $nameImage, [
                // 'format' => 'jpg',
                'width' => 1,
            ]);
        }
        $item = IdCard::create([
            'user_id' => auth()->id(),
            'batch' => $request->post('batch'),
            'folder' => 'idcard',
            'location' => $path,
            'remark' => null,
        ]);
        return redirect()->back()->withErrors(['success' => $item->folder . ' is generate']);
    }

    public function download($id)
    {
        $item = IdCard::findOrFail($id);
        $zip = new ZipArchive;
        // $download_path = 'zip-' . mt_rand(1000, 9999) . '.zip';
        $download_path = $item->location . '.zip';
        if (File::exists(public_path('zip/' . $download_path))) {
            File::delete(public_path('zip/' . $download_path));
        }
        if ($zip->open(public_path('zip/' . $download_path), ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE)) {
            $files = File::files(public_path('idcard/' . $item->location));
            foreach ($files as $key => $value) {
                $zip->addFile($value, basename($value));
            }
            $zip->close();
        }
        return response()->download(public_path('zip/' . $download_path));
    }

    public function delete($id)
    {
        $item = IdCard::findOrFail($id);
        if (File::exists(public_path('zip/' . $item->location . '.zip'))) {
            File::delete(public_path('zip/' . $item->location . '.zip'));
        }

        if (File::exists(public_path('idcard/' . $item->location))) {
            File::deleteDirectory(public_path('idcard/' . $item->location));
        }
        $item->delete();
        return redirect()->back()->withErrors(['success' => $item->folder . ' is deleted']);
    }
    
    public function search()
    {
        $batchs = students::select('Batch')->orderByDesc('Batch')->whereStatus(true)->groupBy('Batch')->get();
        return view('Admin.id-card.search', compact('batchs'));
    }

    public function result(Request $request)
    {
        $data = $request->validate([
            'from_date' => 'nullable|date|max:50',
            'to_date' => 'nullable|date|max:50',
            'batch' => 'nullable|numeric|digits:4',
            'keyword' => 'nullable|string|min:2'
        ]);

        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $batch = $request->get('batch');
        $keyword = $request->get('keyword');

        $query = students::query();
        $query->select([
            'id', 'FullName', 'Batch', 'PhoneNumber', 'Email', 'Profession', 'FilePath', 'UserId', 'created_at'
        ]);
        $query->when($from_date && $to_date, function ($sql) use ($from_date, $to_date) {
            if ($from_date < $to_date) {
                $sql->whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date]);
            } else {
                $sql->whereDate(DB::raw('DATE(created_at)'), '=', $from_date);
            }
        });
        $query->when(request('batch', false), function ($q, $batch) {
            return $q->where('Batch', $batch);
        });
        $query->when($keyword, function ($sql) use ($keyword) {
            $sql->where(function ($q) use ($keyword) {
                $q->where('FullName', 'like', "%$keyword%")
                    ->orWhere('Profession', 'like', "%$keyword%")
                    ->orWhere('PhoneNumber', '=', $keyword)
                    ->orWhere('UserId', '=', $keyword);
            });
        });

        $students = $query->paginate(20);
        return view('Admin.id-card.result', compact('students'));
    }

    public function single_generator($id)
    {
        $student = students::select([
            'Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath'
        ])->whereStatus(true)->where('id', '=', $id)->first();

        $path = $student->Batch . '_' . time();

        $snappy = App::make('snappy.image');
        $html = view('Admin.id-card.generator', compact('student'))->render();
        $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
        $nameImage = $idCardName . '.jpg';
        $snappy->generateFromHtml($html, public_path('idcard/' . $path . '/') . $nameImage, [
            // 'format' => 'jpg',
            'width' => 1,
        ]);
        return response()->download(public_path('idcard/' . $path . '/' . $student->UserId . '.jpg'));
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'from_date' => 'nullable|date|max:50',
            'to_date' => 'nullable|date|max:50',
            'batch' => 'nullable|numeric|digits:4'
        ]);

        $from_date = $request->get('from_date');
        $to_date = $request->get('to_date');
        $batch = $request->get('batch');
        $keyword = $request->get('keyword');

        $path = $request->post('batch') . '_' . time();
        $batchs = students::select('Batch', 'FullName', 'PhoneNumber', 'Profession', 'BloodGroup', 'UserId', 'FilePath')->orderByDesc('Batch')->whereStatus(true)->where('Batch', '=', $request->post('batch'))->get();

        $query = students::query();
        $query->select([
            'id', 'FullName', 'Batch', 'PhoneNumber', 'Email', 'Profession', 'BloodGroup', 'FilePath', 'UserId', 'created_at'
        ]);
        $query->when($from_date && $to_date, function ($sql) use ($from_date, $to_date) {
            if ($from_date < $to_date) {
                $sql->whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date]);
            } else {
                $sql->whereDate(DB::raw('DATE(created_at)'), '=', $from_date);
            }
        });
        $query->when(request('batch', false), function ($q, $batch) {
            return $q->where('Batch', $batch);
        });
        $query->when($keyword, function ($sql) use ($keyword) {
            $sql->where(function ($q) use ($keyword) {
                $q->where('FullName', 'like', "%$keyword%")
                    ->orWhere('Profession', 'like', "%$keyword%")
                    ->orWhere('PhoneNumber', '=', $keyword)
                    ->orWhere('UserId', '=', $keyword);
            });
        });
        $query->whereStatus(true);

        $batchs = $query->get();

        foreach ($batchs as $student) {
            $snappy = App::make('snappy.image');
            $html = view('Admin.id-card.generator', compact('student'))->render();
            $idCardName = $student->UserId ?? 'idcard-' . mt_rand(10000, 99999);
            $nameImage = $idCardName . '.jpg';
            $snappy->generateFromHtml($html, public_path('idcard/' . $path . '/') . $nameImage, [
                // 'format' => 'jpg',
                'width' => 1,
            ]);
        }
        $item = IdCard::create([
            'user_id' => auth()->id(),
            'batch' => $request->post('batch'),
            'folder' => 'idcard',
            'location' => $path,
            'remark' => null,
        ]);
        return redirect()->route('idcard.view')->withErrors(['success' => $item->folder . ' is generate']);
    }
}
