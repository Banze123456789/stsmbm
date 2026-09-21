@extends('adminlte::page')

@section('title', 'Fornecedores')


@section('content_header')


<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">


    <div>


        <h1 class="mb-0">


            <i class="fas fa-truck text-primary"></i>


            Fornecedores


        </h1>



        <small class="text-muted">


            Almoxarifado de Informática


        </small>


    </div>





    <div class="mt-3 mt-md-0">


        <a
            href="{{ route('almoxarifado.fornecedores.create') }}"
            class="btn btn-success">


            <i class="fas fa-plus"></i>


            Novo Fornecedor


        </a>


    </div>



</div>



@stop







@section('content')



<div class="card card-outline card-primary shadow-sm">





<div class="card-header">


<h5 class="mb-0">


<i class="fas fa-list"></i>


Relação de Fornecedores


</h5>


</div>









<div class="card-body">





<div class="table-responsive">





<table id="table-fornecedores"
       class="table table-striped table-bordered table-hover"
       style="width:100%">






<thead class="bg-primary text-white">



<tr>




<th>

Razão Social

</th>




<th>

Nome Fantasia

</th>




<th>

CNPJ

</th>




<th>

Contato

</th>




<th>

Telefone

</th>




<th class="text-center">

Situação

</th>




<th width="120"
    class="text-center">

Ações

</th>




</tr>




</thead>








<tbody>





@forelse($fornecedores as $fornecedor)



<tr>





<td>


<strong>


{{ $fornecedor->razao_social }}



</strong>


</td>







<td>


{{ $fornecedor->nome_fantasia }}


</td>







<td>


{{ $fornecedor->cnpj }}


</td>







<td>


{{ $fornecedor->contato }}


</td>







<td>


{{ $fornecedor->telefone }}


</td>







<td class="text-center">





@if($fornecedor->ativo)



<span class="badge badge-success">


Ativo


</span>





@else



<span class="badge badge-danger">


Inativo


</span>





@endif





</td>







<td class="text-center">





<a
href="{{ route('almoxarifado.fornecedores.edit',$fornecedor->id) }}"
class="btn btn-warning btn-sm"
title="Editar">



<i class="fas fa-edit"></i>



</a>









<form

id="form-excluir-{{ $fornecedor->id }}"

action="{{ route('almoxarifado.fornecedores.destroy',$fornecedor->id) }}"

method="POST"

class="d-inline">



@csrf


@method('DELETE')






<button

type="button"

class="btn btn-danger btn-sm btn-excluir"

data-form="form-excluir-{{ $fornecedor->id }}"

title="Excluir">



<i class="fas fa-trash"></i>



</button>





</form>





</td>







</tr>






@empty




<tr>



<td colspan="7"
class="text-center py-5">



<i class="fas fa-truck-loading fa-4x text-secondary mb-3"></i>



<h5>


Nenhum fornecedor cadastrado.


</h5>



</td>



</tr>





@endforelse





</tbody>







</table>







</div>







</div>
</div>



</div>



@stop







@section('css')



<style>



.table td,
.table th{


    vertical-align: middle;


}




.dataTables_wrapper{


    width:100%;


}




.dataTables_filter{


    margin-bottom:15px;


}





.dataTables_length{


    margin-bottom:15px;


}





.dataTables_info{


    margin-top:10px;


}





.dataTables_paginate{


    margin-top:10px;


}





table.dataTable tbody tr:hover{


    background-color:#f5f5f5;


}





.btn-sm{


    margin:2px;


}







@media(max-width:768px){



    h1{


        font-size:22px;


    }






    .btn-success{


        width:100%;


        margin-top:10px;


    }






    .card-body{


        padding:10px;


    }






    table{


        font-size:14px;


    }



}






</style>



@stop
@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


$(document).ready(function(){



    $('#table-fornecedores').DataTable({



        autoWidth:false,



        scrollX:true,



        pageLength:25,



        lengthMenu:[

            [10,25,50,100,-1],

            [10,25,50,100,"Todos"]

        ],




        order:[

            [0,'asc']

        ],




        language:{


            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"


        }



    });








    $('.btn-excluir').click(function(e){



        e.preventDefault();





        let form = document.getElementById(

            $(this).data('form')

        );







        Swal.fire({



            title:'Excluir fornecedor?',




            text:'Esta ação não poderá ser desfeita.',




            icon:'warning',




            showCancelButton:true,




            confirmButtonColor:'#dc3545',




            cancelButtonColor:'#6c757d',




            confirmButtonText:'Sim, excluir',




            cancelButtonText:'Cancelar'



        }).then((result)=>{





            if(result.isConfirmed){





                form.submit();





            }





        });






    });







});









@if(session('success'))



Swal.fire({



    toast:true,



    position:'top-end',



    icon:'success',



    title:"{{ session('success') }}",



    showConfirmButton:false,



    timer:3000,



    timerProgressBar:true



});



@endif







@if(session('error'))



Swal.fire({



    icon:'error',



    title:'Erro',



    text:"{{ session('error') }}"



});



@endif






</script>



@stop
