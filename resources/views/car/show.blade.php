
@extends('layouts.main')

@section('content')

<div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Тестовое задание</h3>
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
                    </tr>
                  </thead>
                  <tbody>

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
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
            <!-- /.card -->
            <!-- /.card -->
          </div>
          @endsection()
