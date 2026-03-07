<div>
    <!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
     <h1>ya meroune samhna ya sadiki wlh mn7b ki tz3f </h1>  
    
     @foreach ($jobs as $job )
      <div>{{ $job['title'] }}: {{ $job['salary'] }}</div>
     @endforeach     
    
</div>
