<html>

<head>

    <title>Todo App Demo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
</head>

<body>
   <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="/">Stanley's Todo App Demo</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="/tasks">| All Tasks </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/tasks/completed">| Completed Tasks</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="/tasks/create"> | New Task</a>
      </li>
      
    </ul>
  </div>
</nav>


    @yield('content')
</body>

</html>