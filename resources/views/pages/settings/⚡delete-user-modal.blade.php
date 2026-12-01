<?php

use App\Livewire\Actions\Logout;
use App\Support\PasswordValidation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component {
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => app(PasswordValidation::class)->current(),
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
    <form method="POST" wire:submit="deleteUser" class="space-y-6">
        <div>
            <flux:heading size="lg">Apakah Anda yakin ingin menghapus akun?</flux:heading>

            <flux:subheading>
                Setelah akun dihapus, seluruh data dan sumber daya terkait akan dihapus permanen. Masukkan kata sandi Anda untuk mengonfirmasi penghapusan permanen akun ini.
            </flux:subheading>
        </div>

        <flux:input wire:model="password" label="Kata sandi" type="password" viewable />

        <div class="flex justify-end space-x-2 rtl:space-x-reverse">
            <flux:modal.close>
                <flux:button variant="filled">Batal</flux:button>
            </flux:modal.close>

            <flux:button variant="danger" type="submit" data-test="confirm-delete-user-button">
                Hapus akun
            </flux:button>
        </div>
    </form>
</flux:modal>
