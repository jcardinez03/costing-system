@extends('layouts.app')

@section('title', 'Home')

@section('content')
   <div class="row" style="margin-top: 50px">
        <div class="col">
            <form action="{{ route('product.store') }}" method="post" class="w-50 shadow mx-auto p-3">
                @csrf
                
                <div class="mb-1">
                    <label for="name" class="form-label">Item Name</label>
                    <input type="text" name="name" id="name" class="form-control">
                    @error('name')
                        <p class="text-danger small">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-1">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" name="price" id="price" class="form-control">
                    @error('price')
                        <p class="text-danger small">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-1">
                    <label for="unit-value">Unit Value</label>
                    <input type="number" name="unit_value" id="unit-value" class="form-control">
                    @error('unit_value')
                        <p class="text-danger small">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="unit" class="form-label">Unit</label>
                    <select name="unit" id="unit" class="form-select mb-3">
                        <option value="" hidden>Select Unit</option>
                        <option value="g">gram</option>
                        <option value="kg">kilogram</option>
                        <option value="l">liter</option>
                        <option value="ml">milliliter</option>
                    </select>
                </div>

               
                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add
                    </button>
                </div>
            </form>
        </div>
    </div>

    <hr>

    <div class="row" style="margin-top: 50px">
        <div class="col-8 mx-auto">
            <table class="table table-hover">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Price</th>
                        <th>Unit Value</th>
                        <th>Unit</th>
                        <th>Price Per Unit</th>
                        <th><!-- Action buttons --></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($all_products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->unit_value }}</td>
                            <td>{{ $product->unit }}</td>
                            <td>{{ number_format($product->price_per_unit, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection