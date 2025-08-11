@extends('admin.layouts.admin')
@section('title', 'Case Opener - Admin')
@php($azuriomImages = \Azuriom\Models\Image::all())

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
</script>

@section('content')
    <div class="d-flex gap-3 align-items-center" style="font-size: 12px">
        <a class="btn btn-outline-primary fw-bold" href="https://discord.gg/ghDjpRThbd"><i class="bi bi-discord p-md-1"></i>
            DISCORD</a>
        <button type="button" class="btn btn-outline-success fw-bold"><i class="bi bi-paypal p-md-1"></i>DONATION</button>
    </div>

    <div class="card shadow mb-4 mt-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">{{ trans('case-opener::messages.gest_items') }}</h6>
        </div>
        @if ($errors->any())
            <div class="p-2 m-2 alert alert-danger">
                <strong>{{ trans('case-opener::messages.ups') }}</strong> {{ trans('case-opener::messages.error_data') }}
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="mt-3 ps-4" action="{{ route('case-opener.admin.settings') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="price_spin">{{ trans('case-opener::messages.price_tick') }}
                    ({{ trans('case-opener::messages.by_default') }} 5 {{ money_name() }})</label>
                <input type="number" class="form-control mb-2" id="price_spin" name="price_spin" min='0'
                    value="5">

                @error('price_spin')
                    <span class="invalid-feedback" role="alert"><strong>5</strong></span>
                @enderror
            </div>
            <button type="submit" class="btn btn-success w-full">
                <i class="fas fa-save"></i> {{ trans('case-opener::messages.save') }}
            </button>
        </form>

        <div class="card-body">
            <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#addItemModal">
                {{ trans('case-opener::messages.add_item') }}
            </button>

            <table class="table table-striped table-bordered text-xs">
                <thead>
                    <tr>
                        <th>{{ trans('case-opener::messages.name') }}</th>
                        <th>{{ trans('case-opener::messages.img') }}</th>
                        <th>{{ trans('case-opener::messages.rarety') }}</th>
                        <th>{{ trans('case-opener::messages.type') }}</th>
                        <th>{{ trans('case-opener::messages.price') }}</th>
                        <th>{{ trans('case-opener::messages.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>
                                @forelse ($azuriomImages ?? [] as $image)
                                    <option value="{{ $image->file }}" @if (old('image', $item->image) == $image->file) selected @endif>
                                        {{ $image->name }}
                                    </option>
                                @empty
                                    {{ trans('case-opener::messages.not-img') }}
                                @endforelse
                            </td>
                            <td class="text-xs">{{ $item->rent }}</td>
                            <td>{{ $item->is_item ? 'Item' : money_name() }}</td>
                            <td>{{ $item->price }} {{ money_name() }}</td>
                            <td>
                                <form method="POST" action="{{ route('case-opener.admin.deletes', $item->id) }}"
                                    onsubmit="return confirm({{ trans('case-opener::messages.delete') }});">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-sm btn-danger ">{{ trans('case-opener::messages.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">{{ trans('case-opener::messages.not-item') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
        {{ trans('case-opener::messages.check_log') }}
    </button>

    <!-- Modal -->
    <div class="modal fade w-100" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div style="max-width: unset;" class="modal-dialog w-100 d-flex justify-content-center" role="document">
            <div style="width: 800px;height: max-content;" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ trans('case-opener::messages.visu_log') }} - Case
                        Opener</h5>
                </div>
                <div style="max-height: 500px" class="modal-body overflow-y-auto">
                    <table class="table bg-dark-subtle">
                        <thead>
                            <tr>
                                <th scope="col">{{ trans('case-opener::messages.player') }}</th>
                                <th scope="col">{{ trans('case-opener::messages.date') }}</th>
                                <th scope="col">{{ trans('case-opener::messages.winning') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($logs->isEmpty())
                                <tr class="text-center">
                                    <td colspan="4">{{ trans('case-opener::messages.not-data-now') }}</td>
                                </tr>
                            @endif

                            @foreach ($logs as $log)
                                <tr>
                                    <td>{{ $log->player->name ?? trans('case-opener::messages.unknow') }}</td>
                                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $log->item->name ?? trans('case-opener::messages.unknow') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">{{ trans('case-opener::messages.close') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajout Item -->
    <div class="modal fade" id="addItemModal" tabindex="-1" role="dialog" aria-labelledby="addItemModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('case-opener.admin.stores') }}">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addItemModalLabel">{{ trans('case-opener::messages.adding_item') }}
                        </h5>
                    </div>
                    <div class="modal-body">
                        <div class="form-group  mb-3">
                            <label for="name">{{ trans('case-opener::messages.name') }}</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="image">{{ trans('case-opener::messages.url_image') }}</label>
                            <div class="d-flex align-center py-2">
                                <a class="btn btn-outline-success p-2 rounded-0 "
                                    href="{{ route('admin.images.create') }}" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-upload"></i>
                                </a>
                                <select class="form-select rounded-0" id="image" name="image" type="file"
                                    class="form-control is-invalid">
                                    <option value="">{{ trans('case-opener::messages.nothing') }}</option>
                                    @foreach ($azuriomImages as $image)
                                        <option value="{{ $image->file }}"
                                            @if (old('image', 'test') == $image->file) selected @endif>
                                            {{ $image->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="rent">{{ trans('case-opener::messages.rarety') }}</label>
                            <select class="form-control" id="rent" name="rent">
                                <option style="background-color: blue" value="blue" selected>
                                    {{ trans('case-opener::messages.rarety-blue') }}</option>
                                <option style="background-color: purple" value="purple" selected>
                                    {{ trans('case-opener::messages.rarety-purple') }}</option>
                                <option style="background-color: rgb(209, 156, 165)" value="pink" selected>
                                    {{ trans('case-opener::messages.rarety-pink') }}</option>
                                <option style="background-color: red" value="red" selected>
                                    {{ trans('case-opener::messages.rarety-red') }}</option>
                                <option style="background-color: rgb(177, 177, 8)" value="yellow" selected>
                                    {{ trans('case-opener::messages.rarety-yellow') }}</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="is_item">{{ trans('case-opener::messages.type') }}</label>
                            <select class="form-control" id="is_item" name="is_item">
                                <option value="1" selected>Item ({{ trans('case-opener::messages.màj') }})</option>
                                <option value="0">{{ money_name() }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="price">{{ trans('case-opener::messages.price') }}</label>
                            <input type="number" class="form-control" id="price" name="price" min="0"
                                value="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{ trans('case-opener::messages.cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ trans('case-opener::messages.add') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- <button type="submit" class="btn btn-success w-full"> --}}
    {{-- <i class="fas fa-save"></i> {{ trans('mydailychest::admin.save') }}
        </button> --}}
    <script>
        $(document).ready(function() {
            function togglePriceField() {
                if ($('#is_item').val() == '0') {
                    $('#price').closest('.form-group').show();
                } else {
                    $('#price').closest('.form-group').hide();
                }
            }

            togglePriceField();

            $('#is_item').on('change', function() {
                togglePriceField();
            });
        });
    </script>

@endsection
