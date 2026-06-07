<!-- <h2>Student List</h2>

<a href="/students/create">
    Add Student
</a>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Phone Number</th>
        <th>Section</th>
    </tr>

    @foreach($students as $student)

    <tr>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->course }}</td>
        <td>{{ $student->phone_number }}</td>
        <td>{{ $student->section }}</td>


        <td>
            <a href="/students/{{ $student->id }}/edit">
                Edit
            </a>
            <form action="/students/{{ $student->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">
                    Delete
                </button>
            </form>
        </td>
    </tr>

    @endforeach

</table> -->

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Management System</h2>

        <a href="/students/create" class="btn btn-success">
            Add Student
        </a>
        <a href="{{ route('students.pdf') }}"
   class="btn btn-danger">
    Download PDF
</a>
    </div>
<form action="/students" method="GET" class="mb-3">

    <div class="row">
        <div class="col-md-4">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search by Name, Email, Course, Phone Number or Section"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">
                Search
            </button>
        </div>
    </div>

</form>
    <table class="table table-bordered table-striped table-hover">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Phone Number</th>
                <th>Section</th>
                <th>Photo</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

        @foreach($students as $student)

            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->course }}</td>
                <td>{{ $student->phone_number }}</td>
                <td>{{ $student->section }}</td>

                <td>
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}"
                            width="80"
                            height="80"
                            alt="Student Photo">
                    @else
                    No Photo
                    @endif
                </td>
                <td>
                    <a href="/students/{{ $student->id }}"
                    class="btn btn-info btn-sm">
                    View
                    </a>
                    
                    <a href="/students/{{ $student->id }}/edit"
                       class="btn btn-primary btn-sm">
                        Edit
                    </a>

                    <form action="/students/{{ $student->id }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>

        @endforeach

        </tbody>

    </table>

    <div class="mt-3">
    {{ $students->links() }}
</div>

</div>

</body>
</html>