@php
$type ??= 'text';
$class ??= '';
$value ??= '';
$name ??= '';
$label ??= ucfirst($name);
@endphp

<div @class="(['form-group', $class])">
    <label for="{{$name}}">{{$label}}</label>
    <select name="{{$name}}[]" id="{{$name}}" multiple>
        @foreach($affectation as $k => $v)
            <option value="{{$k}}">{{$v}}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">
            {{$message}}
        </div>
    @enderror
</div>