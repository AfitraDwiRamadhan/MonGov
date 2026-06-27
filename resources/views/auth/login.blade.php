@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white text-center py-4 border-0">
                <i class="fa-solid fa-shield-halved fa-3x mb-2"></i>
                <h5 class="mb-0 fw-bold">Otorisasi Staff Montara</h5>
            </div>
            <div class="card-body p-5">
                
                @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Username Sistem</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="username" class="form-control" required value="{{ old('username') }}" placeholder="Masukkan username...">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted small">Password Sempurna</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-key"></i></span>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Ruang Kerja</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection