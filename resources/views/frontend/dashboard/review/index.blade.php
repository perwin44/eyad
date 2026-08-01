@extends('frontend.layouts.master')

@section('content')

    <div class="frontend-dashboard dashboard">
        <aside class="sidebar">
            <ul>
                <li><a href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="{{ route('profile') }}"><i class="far fa-user"></i> Profile</a></li>
                <li class="active"><a href="{{ route('review.index') }}"><i class="fas fa-star"></i> Reviews</a></li>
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


        {{-- reviewpage --}}
        <div class="main-content">
        <div class="dashboard-card">

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5>All Reviews</h5>
                    <p class="text-muted">Your reviews information.</p>
                </div>
            </div>

            <div class="table-responsive custom-table">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style="width:150px;">Rating</th>
                            <th>Review</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($reviews as $review)
                            <tr>
                                {{-- PRODUCT --}}
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="product-info">
                                            <h6 class="mb-1">{{ $review->product->name }}</h6>
                                            <small class="text-muted">
                                                {{ $review->product->category->name }}
                                            </small>
                                            <div>
                                                <small>By <strong>{{ $review->user->name }}</strong></small>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- RATING --}}
                                <td>
                                    <div class="rating-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa fa-star {{ $i <= $review->rating ? 'active' : '' }}"></i>
                                        @endfor
                                    </div>
                                </td>

                                {{-- REVIEW --}}
                                <td class="review-text">
                                    {{ $review->review }}
                                </td>

                                {{-- DATE --}}
                                <td>
                                    {{ date('d M Y', strtotime($review->created_at)) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No reviews found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $reviews->links() }}
            </div>

        </div>
    </div>



</div>
@endsection
