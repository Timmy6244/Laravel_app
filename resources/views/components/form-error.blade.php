@props(['name'])
@error($name)
    <div class="text-red-400">{{$message}}</div>
@enderror