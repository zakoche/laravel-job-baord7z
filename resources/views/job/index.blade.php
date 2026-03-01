<div>
    <!-- Do what you can, with what you have, where you are. - Theodore Roosevelt -->
     <h1>ya meroune samhna ya sadiki wlh mn7b ki tz3f </h1>  
     <h3> my name is name {{ $name }} </h3>
     @foreach ($jobs as $job )
      <div>{{ $job['title'] }}: {{ $job['salary'] }}</div>
     @endforeach     
    
</div>
