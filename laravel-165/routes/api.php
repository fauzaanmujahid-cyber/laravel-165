use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API Berhasil dibuat!',
        'status' => 200,
        'mahasiswa' => 'Fauzaan Mujahid',
        'modul' => 1
    ]);
});