@extends('layouts.main')


@section('content')
<div class="col-md-6">
    <div class="card card-primary">
        <div class="card-header">
        <h3 class="card-title">Редактирование</h3>
        </div>
        <form role="form" method="post" action="{{ route('car.update',['id' => $car['car_id']]) }}">
        @csrf
		@method('PUT')
            <div class="card-body">
            <div class="form-group">
                <label>Марка</label>
                <select class="form-control" name="brand_id" id="brand-select">
                    <option value="">Выберите марку</option>
                    @foreach ($brands as $brand)
                            <option value="{{ $brand['brand_id'] }}"
                                {{ $brand['brand_id'] == $car['brand_id'] ? 'selected' : '' }}>
                                {{ $brand['brand_name'] }}
                            </option>
                    @endforeach
                </select>
                </div>
                <div class="form-group">
                    <label>Модель</label>
                    <select class="form-control" name="model_id" id="model-select">
                        <option value="">Сначала выберите марку</option>
                        @foreach ($models as $model)
                            <option value="{{ $model['model_id'] }}"
                                {{ $model['model_id'] == $car['model_id'] ? 'selected' : '' }}>
                                {{ $model['model_name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                <label for="exampleInputEmail1">Год выпуска</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter email" value="{{ $car['year']}}" name="year">
                </div>
                <div class="form-group">
                <label for="exampleInputPassword1">Пробег</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Password" value="{{ $car['mileage']}}" name="mileage">
                </div>
                <div class="form-group">
                <label for="exampleInputPassword1">Цвет</label>
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Password" value="{{ $car['color']}}" name="color">
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Сохранить</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const brandSelect = document.getElementById('brand-select');
        const modelSelect = document.getElementById('model-select');

        async function loadModels(brandId) {
            try {
                modelSelect.disabled = true;
                modelSelect.innerHTML = '<option value="">Загрузка...</option>';

                const response = await fetch(`/api/brand/${brandId}/model`);

                if (!response.ok) {
                    throw new Error('Ошибка загрузки');
                }

                const models = await response.json();

                modelSelect.innerHTML = '<option value="">Выберите модель</option>';
                models.models.forEach(model => {
                    const option = new Option(model.model_name, model.model_id);
                    modelSelect.add(option);
                });

                modelSelect.disabled = false;

            } catch (error) {
                modelSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
                console.error('Error loading models:', error);
            }
        }

        brandSelect.addEventListener('change', function() {
            loadModels(this.value);
        });

    });
</script>

@endsection()
