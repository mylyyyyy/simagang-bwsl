@extends('layouts.app')

@section('title', 'Hasil Penilaian Pemagang')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Hasil Penilaian Pemagang</h1>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h5>Matriks Keputusan</h5>
            </div>
            <div class="card-body">

                {{-- Matriks Keputusan --}}
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Pemagang</th>
                                @foreach($criterias as $criteria)
                                    @php
                                        $otomatis = in_array(strtolower($criteria->name_criteria), ['disiplin', 'produktifitas', 'produktivitas']);
                                    @endphp
                                    <th>
                                        {{ $criteria->name_criteria }}
                                        @if($otomatis)
                                            <span class="badge badge-info">Otomatis</span>
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($decisionMatrix as $id => $criteriaData)
                                @php $intern = $interns->firstWhere('id', $id); @endphp
                                @if($intern)
                                    <tr>
                                        <td>{{ $intern->name }}</td>
                                        @foreach($criterias as $criteria)
                                            @php
                                                $value = $criteriaData[$criteria->id] ?? '-';
                                            @endphp
                                            <td>{{ is_numeric($value) ? number_format($value, 2, ',', '.') : $value }}</td>
                                        @endforeach
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Normalisasi --}}
                <h5 class="mt-4">Normalisasi Matriks Keputusan</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Pemagang</th>
                                @foreach($criterias as $criteria)
                                    <th>{{ $criteria->name_criteria }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($normalizedMatrix as $id => $criteriaData)
                                @php $intern = $interns->firstWhere('id', $id); @endphp
                                @if($intern)
                                    <tr>
                                        <td>{{ $intern->name }}</td>
                                        @foreach($criterias as $criteria)
                                            <td>{{ number_format($criteriaData[$criteria->id] ?? 0, 3, ',', '.') }}</td>
                                        @endforeach
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Terbobot --}}
                <h5 class="mt-4">Normalisasi Terbobot</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Pemagang</th>
                                @foreach($criterias as $criteria)
                                    <th>{{ $criteria->name_criteria }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($weightedMatrix as $id => $criteriaData)
                                @php $intern = $interns->firstWhere('id', $id); @endphp
                                @if($intern)
                                    <tr>
                                        <td>{{ $intern->name }}</td>
                                        @foreach($criterias as $criteria)
                                            <td>{{ number_format($criteriaData[$criteria->id] ?? 0, 3) }}</td>
                                        @endforeach
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Ranking --}}
                <h5 class="mt-4">Perhitungan Peringkat (V)</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Rank</th>
                                <th>Nama Pemagang</th>
                                <th>Nilai V</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankedKi as $id => $data)
                                @php $intern = $interns->firstWhere('id', $id); @endphp
                                @if($intern)
                                    <tr>
                                        <td>{{ $data['rank'] }}</td>
                                        <td>{{ $intern->name }}</td>
                                        <td>{{ number_format($data['ki_value'], 4) }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

<style>
    .table th, .table td {
        vertical-align: middle;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
