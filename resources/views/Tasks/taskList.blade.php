<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Task List</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    const apiToken = "{{ session('data')['token'] }}";
</script>

</head>
<body class="bg-light p-4">

  <div class="container">
    <div class="card shadow-lg rounded-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Task List</h4>
        <div>
        <a href="tasks" class="btn btn-primary btn-sm">+ Add Task</a>
         <a href="logout" class="btn btn-danger btn-sm">Logout</a>
</div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Example Row -->
@foreach($tasks as $list)
    <tr>
        <td>{{ $list['id'] ?? '' }}</td>
        <td>{{ $list['title'] ?? '' }}</td>
        <td>{{ $list['description'] ?? '' }}</td>
        <td>
            <span class="badge bg-warning text-dark">
                {{ $list['status'] ?? '' }}
            </span>
        </td>
        <td>
            <button class="btn btn-sm btn-success">Edit</button>
            <button class="btn btn-sm btn-danger">Delete</button>
        </td>
    </tr>
@endforeach

              <!-- Add more rows dynamically -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@vite(['resources/js/app.js'])

<script>
    const userId = "{{ session('data')['user']['id'] }}"; // client user_id

    window.Echo.private(`App.Models.User.${userId}`)
        .listen('.TaskCreated', (event) => {
            console.log("Real-time Task:", event);
            alert(`New Task Created: ${event.title}`);
        });
        
</script>
