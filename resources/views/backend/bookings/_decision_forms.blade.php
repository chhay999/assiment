<form method="POST" action="{{ route('backend.bookings.approve', $booking) }}" class="d-inline">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn {{ $buttonSize }} btn-success" onclick="return confirm('Approve this booking?')">Approve</button>
</form>
<form method="POST" action="{{ route('backend.bookings.decline', $booking) }}" class="d-inline">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn {{ $buttonSize }} btn-danger" onclick="return confirm('Decline this booking? This cannot be undone.')">Decline</button>
</form>
