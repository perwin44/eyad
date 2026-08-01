@extends('frontend.layouts.master')

@section('content')
    {{-- <style>
        .all {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
        }


        .dashboard {
        display: flex;
        min-height: 100vh;
        }

        .sidebar {
        width: 230px;
        background: #ffffff;
        padding: 20px 0;
        border-right: 1px solid #e5e5e5;
        }

        .sidebar ul {
        list-style: none;
        }

        .sidebar ul li {
        margin-bottom: 8px;
        }

        .sidebar ul li a {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 26px;
        text-decoration: none;
        color: #666;
        font-size: 15px;
        transition: 0.3s;
        }

        .sidebar ul li a i {
        width: 18px;
        text-align: center;
        font-size: 15px;
        }

        .sidebar ul li.active a {
        color: #2f6df6;
        font-weight: 500;
        }

        .sidebar ul li a:hover {
        background: #f7f9fc;
        color: #2f6df6;
        }

        .main-content {
        flex: 1;
        padding: 20px 22px;
        }

        .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 26px;
        }

        .topbar h1 {
        font-size: 24px;
        font-weight: 700;
        color: #111;
        }

        .balance {
        font-size: 20px;
        font-weight: 700;
        color: #111;
        }

        .balance span {
        font-size: 16px;
        font-weight: 600;
        margin-right: 6px;
        color: #111;
        }

        .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        }

        .card {
        border-radius: 6px;
        padding: 20px 15px;
        text-align: center;
        color: #fff;
        min-height: 140px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        }

        .card .icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        font-size: 22px;
        }

        .card.green {
        background: #3f9b6b;
        }

        .card.green .icon {
        color: #3f9b6b;
        }

        .card.yellow {
        background: #e4b126;
        }

        .card.yellow .icon {
        color: #e4b126;
        }

        .card.blue {
        background: #3b6ee3;
        }

        .card.blue .icon {
        color: #3b6ee3;
        }

        .card.red {
        background: #d93a49;
        }

        .card.red .icon {
        color: #d93a49;
        }

        .card h2 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
        }

        .card p {
        font-size: 14px;
        font-weight: 500;
        opacity: 0.95;
        }

        @media (max-width: 1100px) {
        .cards {
            grid-template-columns: repeat(2, 1fr);
        }
        }

        @media (max-width: 768px) {
        .dashboard {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
            border-right: none;
            border-bottom: 1px solid #e5e5e5;
        }

        .topbar {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .cards {
            grid-template-columns: 1fr;
        }
        }
    </style> --}}

    <div class="all">
        <div class="frontend-dashboard dashboard">
            <aside class="sidebar">
                <ul>
                    <li class="active"><a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a></li>
                    <li><a href="{{ route('profile') }}"><i class="far fa-user"></i> Profile</a></li>
                    <li><a href="{{ route('review.index') }}"><i class="fas fa-star"></i> Reviews</a></li>
                    <li><a href="{{ route('orders.index') }}"><i class="fas fa-shopping-cart"></i> Purchases</a></li>
                    <li><a href="{{ route('transactions.index') }}"><i class="fas fa-receipt"></i> Transactions</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="javascript:;"
                                onclick="event.preventDefault();
                        this.closest('form').submit();"><i
                                    class="fas fa-sign-out-alt">
                                </i>{{ __('Log Out') }}</a>
                        </form>
                    </li>
                </ul>
            </aside>

            <main class="main-content">
                <div class="topbar">
                    <h1>Welcome back! {{ auth()->user()->name }}</h1>
                    {{-- <div class="balance"><span>Available Balance:</span> $580.00</div> --}}
                </div>

                <div class="cards">
                    <div class="card green">
                        <div class="icon"><i class="fas fa-star"></i></div>
                        <h2>{{ $reviewCounts }}</h2>
                        <p>Total Reviews</p>
                    </div>

                    <div class="card red">
                        <div class="icon"><i class="fas fa-dollar-sign"></i></div>
                        <h2>${{ ($totalSpent) }}</h2>
                        <p>Total Spent</p>
                    </div>

                    <div class="card yellow">
                        <div class="icon"><i class="fas fa-shopping-bag"></i></div>
                        <h2>{{ $purchaseCount }}</h2>
                        <p>Total Purchase</p>
                    </div>

                    <div class="card blue">
                        <div class="icon"><i class="fas fa-box"></i></div>
                        <h2>{{ $totalItems }}</h2>
                        <p>Total Items</p>
                    </div>

                    
                </div>
            </main>
        </div>
    </div>
@endsection
