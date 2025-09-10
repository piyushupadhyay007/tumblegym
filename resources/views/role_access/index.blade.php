@extends('layouts.app')
@section('title', 'Manage Role Access')

@section('content')
<style>
    /* Custom checkbox design */
input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    background-color: #fff !important;
    border: 2px solid #000 !important;
    padding: 6px;
    border-radius: 4px;
    display: inline-block;
    position: relative;
    cursor: pointer;
}

input[type="checkbox"]:checked::after {
    content: "✔" !important;
    color: #000;
    font-size: 14px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

</style>
<div class="container-fluid py-4">
    <div class="card bg-dark border-0 shadow-lg rounded-3">
        <div class="card-header bg-gradient text-white d-flex justify-content-between align-items-center" 
             style="background: linear-gradient(90deg, #0d6efd, #0a58ca);">
            <h4 class="mb-0">⚙️ Manage Role Access</h4>
        </div>
        <div class="card-body text-light">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ✅ {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('role_access.store') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-dark table-hover table-bordered align-middle text-center">
                        <thead class="bg-gradient" 
                               style="background: linear-gradient(90deg, #1f1f1f, #2d2d2d);">
                            <tr>
                                <th style="min-width:220px;" class="text-start"><i class="fa fa-minus-square" aria-hidden="true"></i> Menu</th>
                                @foreach($roles as $role)
                                    <th class="text-uppercase">{{ ucfirst($role) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allMenus as $menu)
                                <tr>
                                    <td class="text-start fw-semibold text-white">
                                        {{ ucfirst(str_replace('_',' ', $menu)) }}
                                    </td>
                                    @foreach($roles as $role)
                                        <td>
                                            <div class="form-check d-flex justify-content-center">
                                                <input class="form-check-input bg-success border-0"
                                                       type="checkbox"
                                                       name="roles[{{ $role }}][]"
                                                       value="{{ $menu }}"
                                                       @if(isset($roleAccess[$role]) && in_array($menu, $roleAccess[$role]->menus ?? [])) checked @endif>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa fa-save"></i> Save Access
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
