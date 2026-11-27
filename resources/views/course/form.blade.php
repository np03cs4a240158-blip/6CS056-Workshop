@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<p>
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $course->name ?? '') }}">
</p>
<p>
    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $course->description ?? '') }}</textarea>
</p>
<p>
    <label for="duration">Duration (weeks)</label>
    <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration ?? '') }}">
</p>
<p>
    <label for="fee">Fee</label>
    <input type="number" step="0.01" id="fee" name="fee" value="{{ old('fee', $course->fee ?? '') }}">
</p>
<p>
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') == $level)>{{ $level }}</option>
        @endforeach
    </select>
</p>
<p>
    <input type="hidden" name="is_active" value="0">
    <label>
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active ?? true))>
        Active
    </label>
</p>