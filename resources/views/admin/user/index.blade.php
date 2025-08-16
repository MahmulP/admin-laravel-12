<x-admin-app-layout>
    <x-index 
        :title="'Data Pengguna'" 
        :headers="['Nama', 'Email', 'Role']" 
        :fields="['name', 'email', 'role']"
        :data="$users"
        :create-route="route('user.create')"
        :edit-route="'user.edit'"
        :delete-route="'user.destroy'"
    />
</x-admin-app-layout>