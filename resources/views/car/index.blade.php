@extends('layouts.main')



@section('content')

<div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Тестовое задание</h3>
              </div>
              <div class="card-body">
                    <a href="{{ route('car.create')}}" class="">
                        <button type="button" class="btn btn-block btn-primary">Добавить</button>
                    </a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Марка</th>
                      <th>Модель</th>
                      <th>Год выпуска</th>
                      <th>Пробег</th>
                      <th>Цвет</th>
                      <th style="width: 40px"></th>
                      <th style="width: 40px"></th>
                      <th style="width: 40px"></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($cars as $car)
                    <tr>
                      <td>{{ $car['car_id'] }}.</td>
                      <td>
                         {{ $car['brand_name'] }}
                      </td>
                      <td>
                         {{ $car['model_name'] }}
                      </td>
                      <td>
                            {{ $car['year'] }}
                      </td>
                      <td>
                            {{ $car['mileage'] }}
                      </td>
                      <td>
                            {{ $car['color'] }}
                      </td>
                      <td><a href="{{ route('car.edit', ['id' => $car['car_id']])}}" class=""><i class="fas fa-edit"></i></a></td>
                      <td><a href="{{ route('car.show', ['id' => $car['car_id']])}}" class=""><i class="fas fa-eye"></i></a></td>
                      <td>
                        <form action="{{ route('car.destroy', ['id' => $car['car_id']])}}" method="post" class="float-left">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Подтвердите удаление')">
                                <i class="fas fa-trash"></i>
                            </button>
						</form>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
            <!-- /.card -->
            <!-- /.card -->
          </div>
          @endsection()
