<a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Edit</a>
@if(auth()->id() !== $user->id)
    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline;" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }}? Tindakan ini tidak dapat dibatalkan.');">
        @csrf
        @method('delete')
        <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus</button>
    </form>
@endif
