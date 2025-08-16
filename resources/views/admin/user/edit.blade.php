<x-admin-app-layout>
    <x-create :title="'Ubah Pengguna'" :fields="[
        [
            'name' => 'name',
            'label' => 'Nama',
            'type' => 'text',
            'class' => 'col-md-6',
            'value' => old('name', $user->name),
        ],
        [
            'name' => 'email',
            'label' => 'Email',
            'type' => 'email',
            'class' => 'col-md-6',
            'value' => old('email', $user->email),
        ],
        [
            'name' => 'password',
            'label' => 'Password',
            'type' => 'password',
            'class' => 'col-md-6',
            'value' => old('password'),
        ],
        [
            'name' => 'password_confirmation',
            'label' => 'Konfirmasi Password',
            'type' => 'password',
            'class' => 'col-md-6',
            'value' => old('password_confirmation'),
        ],
        [
            'name' => 'role',
            'label' => 'Peran',
            'type' => 'select',
            'class' => 'col-md-12',
            'options' => [
                'user' => 'User',
                'admin' => 'Admin',
            ],
            'value' => old('role', $user->role),
        ],
    ]" :action="route('user.update', $user->id)" :method="'PUT'" :backRoute="route('user.index')" :isMultipart="false" />
</x-admin-app-layout>
