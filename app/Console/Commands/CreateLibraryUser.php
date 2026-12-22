<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateLibraryUser extends Command
{
    protected $signature = 'library:user:create';

    protected $description = 'Create a user who can sign in to the library';

    public function handle(): int
    {
        $name = trim((string) $this->ask('اسم المستخدم'));
        $email = mb_strtolower(trim((string) $this->ask('البريد الإلكتروني')));
        $password = (string) $this->secret('كلمة المرور');
        $passwordConfirmation = (string) $this->secret('تأكيد كلمة المرور');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:12'],
        ], [
            'required' => 'حقل :attribute مطلوب.',
            'email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'unique' => 'هذا البريد الإلكتروني مسجل مسبقًا.',
            'min' => 'يجب أن تتكون كلمة المرور من 12 حرفًا على الأقل.',
        ], [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'password' => 'كلمة المرور',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (! hash_equals($password, $passwordConfirmation)) {
            $this->error('كلمتا المرور غير متطابقتين.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->info('تم إنشاء الحساب بنجاح.');

        return self::SUCCESS;
    }
}
