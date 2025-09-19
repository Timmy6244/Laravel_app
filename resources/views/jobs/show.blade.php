<x-layout>
    <x-slot name="heading">
        Job
    </x-slot> 
    <h2><strong>{{$job['title']}}</strong></h2>
    <p>
        This job pays {{$job['salary']}} per year
    </p>
    @can('edit', $job)
        <div class="mt-6">
            <x-button href="/jobs/{{$job['id']}}/edit">Edit Job</x-button>
        </div>
    @endcan
   
</x-layout>