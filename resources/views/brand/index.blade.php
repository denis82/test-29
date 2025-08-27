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
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($brands as $brand)
                    <tr>
                      <td>{{ $brand['brand_id'] }}.</td>
                      <td>
                         {{ $brand['brand_name'] }}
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
