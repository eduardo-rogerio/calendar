@extends('frontend::master', [
    'bodyClass' => '',
    'critical' => 'index.css',
])

@section('title', 'Bem-vindo(a)')
@section('description', 'em breve, seu site estará logo aqui.')

@push('head')
    <style>
        :root {
            --glow-color: #E9FF00;
            --bs-dark-rgb: 0, 0, 0;
        }

        body {
            margin: 0;
            font-family: sans-serif;
            font-size: 2rem;
        }

        table {
            width: 100vw;
            height: calc(100vh - 100px);
        }

        table th {
            padding: 20px;
        }

        table td {
            font-size: 2em;
            font-weight: bold;
        }

        table td.other-month {
            opacity: .5;
        }

        table td, table th {
            text-align: center;
        }

        header {
            display: flex;
            justify-content: space-around;
            align-items: center;
            height: 100px;
        }
    </style>
@endpush

@section('content')
    <main class="vstack justify-content-around flex-grow-1">
        {{-- criar um calendario --}}
        <div class="container justify-content-center">
            <header>
                <a href="{{ route('frontend.index', ['month' => $prev]) }}">Anterior</a>
                <h1>{!! $month !!}</h1>
                <a href="{{ route('frontend.index', ['month' => $next]) }}">Próximo</a>
            </header>
            <div class="table-responsive">
                <table class="table align-middle table-hover table-bordered ">
                    <thead>
                    <tr>
                        <th scope="col">DOM</th>
                        <th scope="col">SEG</th>
                        <th scope="col">TER</th>
                        <th scope="col">QUA</th>
                        <th scope="col">QUI</th>
                        <th scope="col">SEX</th>
                        <th scope="col">SAB</th>
                    </tr>
                    </thead>
                    <tbody>
                    @for($i = 0; $i < 6; $i++)
                        <tr>
                            @for($td = 0; $td < 7; $td++)
                                <td class="{{ (date('Y-m', $startDate) !== date('Y-m', $monthTime)) ? 'other-month':''}}"
                                    scope="row">{{ date('j', $startDate) }}
                                </td>
                                @php
                                    $startDate = strtotime('+1 days', $startDate);
                                @endphp
                            @endfor
                        </tr>
                    @endfor

                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
