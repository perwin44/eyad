@extends('frontend.layouts.master')

@section('content')

    <div class="frontend-dashboard dashboard">
        <aside class="sidebar">
            <ul>
                <li><a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li ><a href="{{ route('profile') }}"><i class="far fa-user"></i> Profile</a></li>
                <li><a href="{{ route('review.index') }}"><i class="fas fa-star"></i> Reviews</a></li>
                <li class="active"><a href="{{ route('orders.index') }}"><i class="fas fa-shopping-cart"></i> Purchases</a></li>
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

        <section class="dashboard-section py-5 flex-grow-1">
        <div class="container-fluid px-4">

            <div class="dashboard-header mb-4">
                <h4>Purchases</h4>
                <p>Your purchase items.</p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th width="10%">ID</th>
                            <th width="44%">Details</th>
                            <th width="33%">Payment Method</th>
                            <th width="55%">Purchase Date</th>
                            <th width="15%" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($purchases as $purchase)
                            <tr>
                                <td>#{{ $purchase->id }}</td>

                                <td>
                                    <strong>{{ $purchase->user->name }}</strong>

                                    @foreach ($purchase->orderProducts as $orderProduct)
                                        <h6 class="mb-1 mt-2">
                                            {{ $orderProduct->product_name }}
                                        </h6>

                                        <small class="text-muted">
                                            {{ $orderProduct->product->category->name ?? 'No Category' }}
                                        </small>
                                        <br>
                                    @endforeach

                                    @for($i = 0; $i < 5; $i++)
                                        <i class="fa fa-star text-warning"></i>
                                    @endfor
                                </td>

                                <td>
                                    {{ $purchase->payment_method }}
                                </td>

                                <td>
                                    {{ $purchase->created_at->format('d/m/Y') }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('orders.show', $purchase->id) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    No purchases found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $purchases->links() }}
            </div>

        </div>
    </section>


    </div>

@endsection