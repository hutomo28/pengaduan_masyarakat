use Illuminate\Support\Facades\Hash;
use App\Models\User;

public function run()
{
    User::create([
        'name' => 'Admin',
        'email' => 'bagoeshutomo28@gmail.com',
        'password' => Hash::make('password123'), // password ini yang nanti dipakai
    ]);
}
