<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="/students" class="btn btn-outline-info fw-bold"
                style="width:60px;height:40px;display:flex;justify-center:center;align-items:center">Back</a>
        </div>
    </nav>

    <div class="container mt-5">
        @if ($student)
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Student Details</h4>
                </div>

                <div class="card-body">
                    <table class="table table-striped">
                        <tr>
                            <th>ID</th>
                            <td>{{ $student->id }}</td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td>{{ $student->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $student->email }}</td>
                        </tr>
                        <tr>
                            <th>Course</th>
                            <td>{{ $student->course }}</td>
                        </tr>
                    </table>
                    <a href="/edit/{{ $student->id }}" class="btn btn-warning">Edit Student</a>
                    <a href="/delete/{{ $student->id }}" class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to delete this student?')">Delete Student</a>
                </div>
            </div>
        @else
            <div class="alert alert-danger">
                No student found.
            </div>
        @endif


    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
