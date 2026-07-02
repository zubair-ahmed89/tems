<form action="{{ route('complaints.store') }}" method="POST">
    @csrf

    <label>Select Exchange</label>

<select name="exchange_id">
    @foreach($exchanges as $exchange)
        <option value="{{ $exchange->id }}">
            {{ $exchange->name }}
        </option>
    @endforeach
</select>

    <input type="text" name="issue_type" placeholder="Issue Type">

    <textarea name="description" placeholder="Description"></textarea>

    <select name="priority">
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
    </select>

    <button type="submit">Submit Complaint</button>
    <a href="{{ route('admin.complaints.edit', $complaint->id) }}" 
class="bg-blue-500 text-white px-3 py-1 rounded">
Edit </a>

</form>