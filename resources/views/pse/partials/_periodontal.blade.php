<div class="card card-warning">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-teeth-open"></i>

            Avaliação Periodontal

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-sm text-center align-middle">

                <thead class="bg-light">

                    <tr>

                        <th>DP16</th>

                        <th>DP11</th>

                        <th>DP24</th>

                        <th>DP44</th>

                        <th>DP31</th>

                        <th>DP36</th>

                        <th style="width:130px">

                            P_PERIO

                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        @php

                            $sextantes = [

                                'dp16',
                                'dp11',
                                'dp24',
                                'dp44',
                                'dp31',
                                'dp36'

                            ];

                        @endphp

                        @foreach($sextantes as $campo)

                            <td>

                                <select
                                    class="form-control form-control-sm periodontal"
                                    name="{{ $campo }}"
                                    id="{{ $campo }}">

                                    <option value="0"
                                        {{ old($campo, $avaliacao->periodontal->$campo ?? '0') == '0' ? 'selected' : '' }}>
                                        0
                                    </option>

                                    <option value="1"
                                        {{ old($campo, $avaliacao->periodontal->$campo ?? '') == '1' ? 'selected' : '' }}>
                                        1
                                    </option>

                                    <option value="2"
                                        {{ old($campo, $avaliacao->periodontal->$campo ?? '') == '2' ? 'selected' : '' }}>
                                        2
                                    </option>

                                    <option value="B"
                                        {{ old($campo, $avaliacao->periodontal->$campo ?? '') == 'B' ? 'selected' : '' }}>
                                        B
                                    </option>

                                    <option value="6"
                                        {{ old($campo, $avaliacao->periodontal->$campo ?? '') == '6' ? 'selected' : '' }}>
                                        6
                                    </option>

                                    <option value="8"
                                        {{ old($campo, $avaliacao->periodontal->$campo ?? '') == '8' ? 'selected' : '' }}>
                                        8
                                    </option>

                                    <option value="X"
                                        {{ old($campo, $avaliacao->periodontal->$campo ?? '') == 'X' ? 'selected' : '' }}>
                                        X
                                    </option>

                                </select>

                            </td>

                        @endforeach

                        <td>

                            <input
                                type="text"
                                id="p_perio"
                                name="p_perio"
                                class="form-control text-center font-weight-bold"
                                value="{{ old('p_perio', $avaliacao->periodontal->p_perio ?? '') }}"
                                readonly>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <div class="alert alert-warning mt-3 mb-0">

            <strong>P_PERIO:</strong>

            É calculado automaticamente considerando o maior código encontrado entre os sextantes.

        </div>

    </div>

</div>