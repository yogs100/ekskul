@extends('layouts.main')

@section('container')
    <section class="section">
        <div class="section-header">
            <h1>Ekstrakurikuler</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                <div class="breadcrumb-item">Tambah Ekstrakurikuler</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card">
                        <form action="/siswaEkstrakurikuler/store" method="post">
                            @csrf
                            <div class="card-header">
                                <h4>Tambah Ekstrakurikuler</h4>
                            </div>
                            <div class="card-body">
                                <input type="hidden" name="siswa_id" value="{{ Auth::guard('siswa')->user()->id }}">
                                <div class="form-group">
                                    <label>NIS</label>
                                    <input type="text" name="nis_id" class="form-control"
                                        value="{{ Auth::guard('siswa')->user()->nis }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" class="form-control"
                                        placeholder="{{ Auth::guard('siswa')->user()->nama }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Nama Ekstrakurikuler</label>
                                    <select name="ekstrakurikuler_id" class="form-control" required>
                                        @foreach ($ekstrakurikulers as $ekstrakurikuler)
                                            <option value="{{ $ekstrakurikuler->id }}">
                                                {{ $ekstrakurikuler->ekstrakurikuler }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <a href="/siswaEkstrakurikuler" class="btn btn-secondary">Cancel</a>
                                <button class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
