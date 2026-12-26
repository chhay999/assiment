<form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="d-inline">
    @csrf
    @method('PATCH')
    <button type="submit" class="{{ $buttonClass }}" onclick="return confirm('Cancel this booking? This cannot be undone.')">Cancel</button>
</form>
