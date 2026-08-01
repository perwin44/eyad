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

        <section class="dashboard-section">
        <div class="container-fluid">

            <div class="item-card">

                <div class="d-flex align-items-center justify-content-between item-header">
                    <div>
                        <h5>{{ __('Item Details') }}</h5>
                        <p>{{ __('Your items information') }}.</p>
                    </div>

                    <div>
                        <a href="{{ route('orders.index') }}" class="btn btn-primary">
                            {{ __('Go Back') }}
                        </a>
                    </div>
                </div>

                <div class="table-responsive details-table">
                    <table class="table">
                        <tbody>

                            <tr>
                                <td>{{ __('Item Id') }}</td>
                                <td>#{{ $purchaseItem->invoice_id }}</td>
                            </tr>

                            <tr>
                                <td>{{ __('Author Name') }}</td>
                                <td>{{ $purchaseItem->user->name }}</td>
                            </tr>


                            <tr>
                                <td>{{ __('Item Name') }}</td>
                                <td>
                                    @foreach ($purchaseItem->orderProducts as $orderProduct)
                                        <div>{{ $orderProduct->product_name }}</div>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td>{{ __('Item Url') }}</td>
                                <td>
                                    @foreach ($purchaseItem->orderProducts as $orderProduct)
                                        <div>
                                            <a href="{{ route('product-detail', $orderProduct->product->slug) }}">
                                                {{ $orderProduct->product_name }}
                                            </a>
                                        </div>
                                    @endforeach
                                </td>
                            </tr>

                            <tr>
                                <td>{{ __('Variants') }}</td>
                                <td>
                                    @php
                                        $foundVariants = false;
                                    @endphp

                                    @foreach ($purchaseItem->orderProducts as $orderProduct)
                                        @if(!empty($orderProduct->variants))
                                            @php
                                                $foundVariants = true;
                                                $variants = json_decode($orderProduct->variants, true);
                                            @endphp

                                            @if(is_array($variants))
                                                @foreach($variants as $variant)
                                                    <div>{{ $variant }}</div>
                                                @endforeach
                                            @else
                                                <div>{{ $orderProduct->variants }}</div>
                                            @endif
                                        @endif
                                    @endforeach

                                    @if(!$foundVariants)
                                        <div>{{ __('No variants found') }}</div>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td>{{ __('Total Item Purchase') }}</td>
                                <td>${{ $purchaseItem->transaction->amount }}</td>
                            </tr>

                            <tr>
                                <td>{{ __('Purchase Date') }}</td>
                                <td>{{ $purchaseItem->created_at->format('d/m/Y') }}</td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </section>



    </div>

@endsection