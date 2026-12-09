@extends('zones.components.layouts')
@section('title', 'Select Seat - Standard Zone 1')
@section('content')

<div class="main-wrapper">
    
    <div class="title-container">
        <h1 class="title">STANDARD ZONE 1</h1>
        <p class="detail">Try selecting an available seat in this demo</p>
    </div>

    <div class="seat-map-container">
        
        <div class="legend">
            <div class="legend-item">
                <div class="legend-box legend-available"></div>
                <span>Available</span>
            </div>
            <div class="legend-item">
                <div class="legend-box legend-sold"></div>
                <span>Sold Out</span>
            </div>
        </div>

        @php
            // กำหนดแถวที่ต้องการแสดงในโซนนี้
            $rows = ['H', 'I', 'J', 'K', 'L', 'M'];
        @endphp

        @foreach($rows as $row)
        <div class="seat-row">
            <div class="row-label">{{ $row }}</div>

            @foreach ($seatData as $seat)
                @if (strpos($seat->name, $row) === 0 && $seat->zone == 1)
                    
                    @if ($seat->is_active == 1)
                        <button type="button" class="seat-btn available" aria-pressed="false">
                            {{ substr($seat->name, 1) }} </button>
                    @else
                        <button class="seat-btn sold" disabled>
                            X
                        </button>
                    @endif

                @endif
            @endforeach

            <div class="row-label">{{ $row }}</div>
        </div>
        @endforeach

        <div class="stage">STAGE</div>

    </div>
    <a href="{{ route('zone') }}">Back to the seat map</a>
</div>

@endsection