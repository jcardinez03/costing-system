@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="row">
        <div class="col">
            <form action="" method="post" class="w-50 shadow">
                @csrf
                
                <div class="mb-1">
                    <label for="name" class="form-label">Item Name</label>
                    <input type="text" name="name" id="name" class="form-control">
                </div>

                <div class="mb-1">
                    <label for="name" class="form-label">Price</label>
                </div>

                <select name="unit" id="unit" class="form-select">
                    <option value="" hidden>Select Unit</option>
                    <option value="g">g</option>
                    <option value="kg">kg</option>
                    <option value="l">l</option>
                    <option value="ml">ml</option>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add
                </button>
            </form>
        </div>
    </div>
@endsection