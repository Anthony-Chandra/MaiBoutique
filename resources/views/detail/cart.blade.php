@extends('template.detail')
@section('title')
Cart Detail
@endsection
@section('subtitle')
Edit Cart
@endsection
@section('SuccessButton')
Update Cart
@endsection
@section('quantity')
{{$item->quantity}}@endsection
@section('FormAction')
/detailCart/updateCart
@endsection
@section('DangerButton')
Back
@endsection
@section('BackLink')
/cart
@endsection

