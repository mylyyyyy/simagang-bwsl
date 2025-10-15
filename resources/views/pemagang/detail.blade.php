@extends('layouts.app')

@section('title', 'Detail Hasil Penilaian')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Detail Hasil Penilaian</h1>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h5>Detail Penilaian</h5>
            </div>
            <div class="card-body">

                <!-- Table for Nilai -->
                <h5 class="mt-4">Nilai</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Kriteria</th>
                                @foreach($managers as $manager)
                                    <th>{{ $manager->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($criterias as $criteria)
                                <tr>
                                    <td>{{ $criteria->name_criteria }}</td>
                                    @foreach($managers as $manager)
                                        <td>
                                            {{ number_format($evaluationResults->where('manager_id', $manager->id)->where('criteria_id', $criteria->id)->first()->nilai ?? 0, 2, ',', '.') }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Table for Nilai Normalisasi -->
                <h5 class="mt-4">Nilai Normalisasi</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Kriteria</th>
                                @foreach($managers as $manager)
                                    <th>{{ $manager->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($criterias as $criteria)
                                <tr>
                                    <td>{{ $criteria->name_criteria }}</td>
                                    @foreach($managers as $manager)
                                        <td>
                                            {{ number_format($normalizedValues[$manager->id][$criteria->id] ?? 0, 3, ',', '.') }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Table for Nilai Terbobot -->
                <h5 class="mt-4">Nilai Terbobot</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Kriteria</th>
                                @foreach($managers as $manager)
                                    <th>{{ $manager->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($criterias as $criteria)
                                <tr>
                                    <td>{{ $criteria->name_criteria }}</td>
                                    @foreach($managers as $manager)
                                        <td>
                                            {{ number_format($weightedValues[$manager->id][$criteria->id] ?? 0, 3, ',', '.') }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Table for Si -->
                <h5 class="mt-4">Si</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Kriteria</th>
                                @foreach($managers as $manager)
                                    <th>{{ $manager->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($criterias as $criteria)
                                <tr>
                                    <td>{{ $criteria->name_criteria }}</td>
                                    @foreach($managers as $manager)
                                        <td>
                                            {{ number_format($siValues[$manager->id][$criteria->id] ?? 0, 3, ',', '.') }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

               <!-- Table for Ki -->
<h5 class="mt-4">Peringkat Alternatif (Ki)</h5>
<div class="table-responsive">
    <table class="table table-striped">
        <thead class="thead-light">
            <tr>
                <th>Ranking</th> <!-- New column for Ranking -->
                <th>Nama Manager</th>
                <th>Ki</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rankedManagers as $index => $rankedManager)
                <tr>
                    <td>{{ $index + 1 }}</td> <!-- Display ranking -->
                    <td>{{ $rankedManager['manager']->name }}</td>
                    <td>
                        {{ number_format($rankedManager['ki'], 4, ',', '.') }}
                    </td>
                </tr>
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
    /* Custom styles to remove borders */
    .table {
        border: none; /* Remove table border */
    }
    .table th, .table td {
        border: none; /* Remove cell borders */
    }
    .table th {
        background-color: #f8f9fa; /* Light background for header */
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
