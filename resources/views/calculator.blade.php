@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">🧮 Simple Calculator</h2>

    <div class="card p-4">
        <input type="number" id="num1" class="form-control mb-2" placeholder="First number">
        <input type="number" id="num2" class="form-control mb-2" placeholder="Second number">

        <div class="d-flex gap-2 mb-2">
            <button class="btn btn-success w-100" onclick="calculate('+')">+</button>
            <button class="btn btn-danger w-100" onclick="calculate('-')">-</button>
            <button class="btn btn-warning w-100" onclick="calculate('*')">×</button>
            <button class="btn btn-info w-100" onclick="calculate('/')">÷</button>
        </div>

        <input type="text" id="result" class="form-control text-center" placeholder="Result" readonly>
        <button class="btn btn-secondary w-100 mt-2" onclick="clearFields()">Clear</button>
    </div>
</div>

<script>
function calculate(op){
    let a = parseFloat(document.getElementById('num1').value);
    let b = parseFloat(document.getElementById('num2').value);
    let res = document.getElementById('result');
    if(isNaN(a) || isNaN(b)){ res.value = 'Enter numbers'; return; }
    if(op=='+') res.value = a + b;
    if(op=='-') res.value = a - b;
    if(op=='*') res.value = a * b;
    if(op=='/') res.value = b===0 ? "Can't divide by zero" : (a/b).toFixed(2);
}
function clearFields(){ document.getElementById('num1').value=''; document.getElementById('num2').value=''; document.getElementById('result').value=''; }
</script>
@endsection