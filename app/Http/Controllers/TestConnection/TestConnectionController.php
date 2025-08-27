<?php




namespace App\Http\Controllers\TestConnection;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class TestConnectionController extends Controller
{
    use ApiResponse;

    public function j()
    {
        return response()->json([
            'status' => true,
            'message' => 'تم تنفيذ الطلب بنجاح',
            'data' => []
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function j2()
    {
        return $this->success(
           
            'تمت العملية بنجاح', 
            [
                'sample_data' => 123,
                'name' => 'MyFuelApp',
                'version' => '1.0.0',
                'author' => 'MU-CODE'
            ], 
            200, 
            [],
            null,
            [
                'dev_msg' => 'Success Process in Dev Mode'
            ]
        );
    }

    public function testConnection()
    {
        try {
            $pdo = DB::connection()->getPdo();
            $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
            $version = $pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);
            $result = DB::select('SELECT NOW()');

            return $this->success(
            
                'تم الاتصال بقاعدة البيانات بنجاح',
                [
                    'database' => config('database.default'),
                    'driver'   => $driver,
                    'version'  => $version,
                    'current_time' => $result[0]?->{"NOW()"} ?? null,
                ],
                200,
              
               
            );
        } catch (Throwable $e) {
            return $this->ExceptionError(
               $e,
                'فشل الاتصال بقاعدة البيانات',
              
                500,
                ['error' => 'Database connection failed.',
                    'api_version' => 'v1.0',
                    'host'        => config('database.connections.mysql.host'),
                    'port'        => config('database.connections.mysql.port'),
                ]
            );
        }
    }
}
