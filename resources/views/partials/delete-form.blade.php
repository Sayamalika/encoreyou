<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm('{{ $confirm ?? 'Hapus data ini?' }}')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">{{ $label ?? 'Hapus' }}</button>
</form>
