@extends('layout')

@section('content')
<div>
    <h3>NEW USER</h3>
</div>
<div>
    <form action="{{route('store')}}" method="post">
        @csrf
        <div class="row">
            <div class="col-md-12">
                <label for="" class="form-lable">name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-12">
                <label for="" class="form-lable">age</label>
                <input type="text" name="age" class="form-control" required>
            </div>
            <div class="col-md-12">
                <label for="" class="form-lable">address</label>
                <input type="text" name="address" class="form-control" required>
            </div>
            <div>

                <button type="submit" class="btn btn-primary">submit</button>
            </div>
        </div>
    </form>
</div>
@endsection