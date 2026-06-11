@extends('layout.app')
<div class="container-fluid pt-4 px-4 "  style="background-color: #F1F5F8" >
    <div class="">
        <div class="">
            <h4 class="mb-0">Motoristas</h4>
        </div>

        <div class="" style="background-color: #FFF">
            <div class="d-flex justify-content-center mt-4">
                {{ $drivers->links('components.paginate', ['paginator' => $drivers]) }}
            </div>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th colspan="5" style="width: 50%">Nome do Motorista</th>
                        <th colspan="3" style="width: 25%" class="text-center">Pedidos</th>
                        <th colspan="3" style="width: 25%" class="text-center">Entregas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                        <tr class="table-{{$driver->color}}">
                            <td colspan="5">{{ $driver->name }}</td>
                            <td colspan="3" class="text-center">
                                <a class="">{{ $driver->orders_count }}</a>
                            </td>
                            <td colspan="3" class="text-center">
                                <a class="">{{ $driver->delivered_orders_count }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">Nenhum motorista encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </div>
</div>
