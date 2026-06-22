<div>
    <h5>job board</h5>
    @foreach ($jobs as $job)
        <div>{{ $job['title'] }}: {{ $job['salary'] }}</div>
        
    @endforeach
</div>
 