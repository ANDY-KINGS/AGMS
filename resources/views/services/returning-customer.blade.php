@extends('layouts.app')

@section('title', 'Returning Customer - AGMS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Returning Customer Service</h2>
    <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to List
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-arrow-repeat me-2"></i>Select Customer
    </div>
    <div class="card-body">
        <div class="row">
            @forelse($customers as $customer)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $customer->full_name }}</h5>
                        <p class="card-text text-muted mb-2">
                            <i class="bi bi-telephone me-1"></i>{{ $customer->phone }}
                        </p>
                        <p class="card-text">
                            <span class="badge bg-info">{{ $customer->vehicles->count() }} Vehicle(s)</span>
                        </p>
                        
                        @if($customer->vehicles->isNotEmpty())
                            <hr>
                            <h6 class="small fw-bold">Select Vehicle:</h6>
                            <div class="list-group list-group-flush">
                                @foreach($customer->vehicles as $vehicle)
                                <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" 
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $vehicle->registration_number }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $vehicle->full_name }}</small>
                                    </div>
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning mt-3 mb-0">
                                No vehicles registered.
                                <a href="{{ route('vehicles.create', ['customer_id' => $customer->id]) }}">Add one</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No returning customers found. <a href="{{ route('customers.create') }}">Create a new customer</a> first.
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
