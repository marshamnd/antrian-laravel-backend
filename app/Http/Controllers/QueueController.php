<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status'); // Ambil parameter 'status' dari query string

        // Tentukan cache key berdasarkan status
        $cacheKey = $status ? "queues_data_{$status}" : 'queues_data';

        // Ambil data dari cache jika tersedia, jika tidak ambil dari DB
        $queues = Cache::remember($cacheKey, 10, function () use ($status) {
            if ($status) {
                // Jika ada filter status, ambil data sesuai status
                return Queue::where('status', $status)->get();
            }
            // Jika tidak ada filter, ambil semua data
            return Queue::all();
        });

        return response()->json(["status" => true, "data" => $queues]);
    }

    // Menambahkan antrian baru
    public function store(Request $request)
    {

        $request->validate([
            'polyclinic' => 'required|string|max:50',
        ]);

        $queueNumber = strtoupper(substr($request->polyclinic, 0, 1)) . '-' . str_pad(Queue::where('polyclinic', $request->polyclinic)->count() + 1, 3, '0', STR_PAD_LEFT);

        $queue = Queue::create([
            'polyclinic' => $request->polyclinic,
            'queue_number' => $queueNumber,
        ]);

        return response()->json(["status" => true, "data" => $queue]);
    }

    // Menampilkan detail antrian berdasarkan ID
    public function show($id)
    {
        $queue = Queue::findOrFail($id);
        // $queue = Queue::findOrFail($id);

        return response()->json(["status" => true, "data" => $queue]);
    }

    // Mengupdate status antrian
    public function update(Request $request, $id)
    {
        $queue = Queue::findOrFail($id);
        $queue->update($request->only('status'));
        return response()->json(["status" => true, "data" => $queue]);
    }

    // Menghapus antrian berdasarkan ID
    public function destroy($id)
    {
        $queue = Queue::findOrFail($id);
        $queue->delete();

        return response()->json(["status" => true, "data" => null], 200);
    }
}
