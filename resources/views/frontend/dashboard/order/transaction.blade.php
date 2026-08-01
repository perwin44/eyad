@extends('frontend.layouts.master')

@section('content')

    <div class="frontend-dashboard dashboard">
        <aside class="sidebar">
            <ul>
                <li><a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li ><a href="{{ route('profile') }}"><i class="far fa-user"></i> Profile</a></li>
                <li><a href="{{ route('review.index') }}"><i class="fas fa-star"></i> Reviews</a></li>
                <li ><a href="{{ route('orders.index') }}"><i class="fas fa-shopping-cart"></i> Purchases</a></li>
                <li class="active"><a href="{{ route('transactions.index') }}"><i class="fas fa-receipt"></i> Transactions</a></li>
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

         <section class="dashboard-section">
        <div class="container-fluid">

            <div class="transaction-card">

                <div class="dashboard-header">
                    <h5>{{ __('Transactions') }}</h5>
                    <p>{{ __('Your Transaction History') }}.</p>
                </div>

                <div class="table-responsive transaction-table">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Transaction Id</th>
                                <th>Method</th>
                                <th>Paid Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $transaction->transaction_id }}
                                    </td>

                                    <td>
                                        {{ ucfirst($transaction->payment_method) }}
                                    </td>

                                    <td>
                                        ${{ number_format($transaction->amount, 2) }}
                                    </td>

                                    <td>
                                        <span class="badge 
                                            {{ $transaction->order->order_status == 'delivered' ? 'bg-success' :
                                            ($transaction->order->order_status == 'canceled' ? 'bg-danger' : 'bg-warning') }}
                                            text-white">

                                            {{ ucfirst($transaction->order->order_status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        {{ __('No transaction found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>

            </div>

        </div>
    </section>


    </div>


@endsection