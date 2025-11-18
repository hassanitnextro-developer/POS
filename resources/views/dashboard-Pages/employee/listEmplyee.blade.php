@extends('layouts.main')
@section('content')
<style>
    .action-btns {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
    }
    .btn-action {
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-edit { background-color: #4CAF50; color: white; }
    .btn-edit:hover { background-color: #45a049; }
    .btn-delete { background-color: #f44336; color: white; }
    .btn-delete:hover { background-color: #d32f2f; }
</style>

<div class="main-wrapper">
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">All Employee</h3>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Employees</h4>
                            <a href="{{ route('addEmp') }}" class="btn btn-sm btn-warning">Add Employee</a>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table datanew">
                                    <thead>
                                        <tr>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>User Name</th>
                                            <th>Image</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Country</th>
                                            <th>City</th>
                                            <th>State</th>
                                            <th>Address</th>
                                            <th>Postal Code</th>
                                            <th>Boss Email</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($emp as $item)
                                        <tr data-id="{{ $item->id }}">
                                            <td class="fname">{{ $item->fname }}</td>
                                            <td class="lname">{{ $item->lname }}</td>
                                            <td class="uname">{{ $item->Uname }}</td>
                                            <td class="image">
                                                <img src="{{ asset($item->image) }}" height="60" width="60">
                                            </td>
                                            <td class="email">{{ $item->email }}</td>
                                            <td class="phone">{{ $item->phone }}</td>
                                            <td class="country">{{ $item->country }}</td>
                                            <td class="city">{{ $item->city }}</td>
                                            <td class="state">{{ $item->state }}</td>
                                            <td class="address">{{ $item->address }}</td>
                                            <td class="postal">{{ $item->postal }}</td>
                                            <td>{{$item->user->email}}</td>
                                            <td>
                                                <div class="action-btns">
                                                    <button class="btn-action btn-edit" onclick="editRow(this)">Edit</button>
                                                    <button class="btn-action btn-cancel" style="display:none;" onclick="cancelRow(this)">Cancel</button>
                                                </div>
                                                <form action="{{route('deleteEmp',$item->id)}}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn btn-sm bg-warning delete-btn">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inline Edit Script -->
<script>
function editRow(btn) {
    let row = btn.closest("tr");
    let cancelBtn = row.querySelector(".btn-cancel");
    let id = row.getAttribute("data-id");

    if (btn.innerText === "Save") {
        let formData = new FormData();
        formData.append("_token", "{{ csrf_token() }}");
        formData.append("_method", "PUT");

        formData.append("fname", row.querySelector(".fname input").value);
        formData.append("lname", row.querySelector(".lname input").value);
        formData.append("Uname", row.querySelector(".uname input").value);
        formData.append("email", row.querySelector(".email input").value);
        formData.append("phone", row.querySelector(".phone input").value);
        formData.append("country", row.querySelector(".country input").value);
        formData.append("city", row.querySelector(".city input").value);
        formData.append("state", row.querySelector(".state input").value);
        formData.append("address", row.querySelector(".address input").value);
        formData.append("postal", row.querySelector(".postal input").value);

        let imageInput = row.querySelector(".image input[type='file']");
        if (imageInput && imageInput.files.length > 0) {
            formData.append("image", imageInput.files[0]);
        }

        fetch(`/admin/dashboard/updateEmployee/${id}`, {
            method: "POST", // Laravel PUT ke liye POST use karo
            body: formData
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                row.querySelector(".fname").innerHTML = formData.get("fname");
                row.querySelector(".lname").innerHTML = formData.get("lname");
                row.querySelector(".uname").innerHTML = formData.get("Uname");
                row.querySelector(".email").innerHTML = formData.get("email");
                row.querySelector(".phone").innerHTML = formData.get("phone");
                row.querySelector(".country").innerHTML = formData.get("country");
                row.querySelector(".city").innerHTML = formData.get("city");
                row.querySelector(".state").innerHTML = formData.get("state");
                row.querySelector(".address").innerHTML = formData.get("address");
                row.querySelector(".postal").innerHTML = formData.get("postal");

                if (res.image) {
                    row.querySelector(".image").innerHTML = `<img src="/${res.image}" height="60" width="60">`;
                }

                btn.innerText = "Edit";
                cancelBtn.style.display = "none";
                alert("✅ Employee updated successfully!");
            }
        })
        .catch(err => console.error(err));

    } else {
        row.querySelectorAll("td").forEach(cell => {
            if (cell.classList.contains("fname") || cell.classList.contains("lname") ||
                cell.classList.contains("uname") || cell.classList.contains("email") ||
                cell.classList.contains("phone") || cell.classList.contains("country") ||
                cell.classList.contains("city") || cell.classList.contains("state") ||
                cell.classList.contains("address") || cell.classList.contains("postal")) {
                let val = cell.innerText.trim();
                cell.innerHTML = `<input type="text" value="${val}" class="form-control">`;
            }
            if (cell.querySelector("img")) {
                let img = cell.querySelector("img").getAttribute("src");
                cell.innerHTML = `
                    <div>
                        <img src="${img}" height="60" width="60" style="display:block; margin-bottom:5px;" class="preview-img">
                        <input type="file" class="form-control" onchange="previewImage(this)">
                    </div>`;
            }
        });
        btn.innerText = "Save";
        cancelBtn.style.display = "inline-block";
    }
}

function cancelRow(btn) {
    window.location.reload();
}

// 🔥 Preview Function for image replace
function previewImage(input) {
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function (e) {
            let preview = input.closest("div").querySelector(".preview-img");
            preview.src = e.target.result; // old image replaced with new preview
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<script>
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // Form submit rokna
            let form = this.closest('form'); // Button ka parent form lo

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
