<x-layout>
    <x-slot name="heading">
        Job Listings
    </x-slot> 
<article class="space-y-4">
    @foreach ($jobs as $job) 
            <a  href="/jobs/{{$job['id']}}" class="hover:underline block  border border-gray-200 rounded-lg  px-4 py-4">
                <div class="text-2xl text-red-800"><strong>{{$job->employer['name']}}</strong></div>
                <div><strong>{{$job['title']}}:</strong> Pays {{$job['salary']}} per year</div>
            </a>
        
    @endforeach
    <div>
        {{$jobs->links()}}
    </div>
</article>
</x-layout>     