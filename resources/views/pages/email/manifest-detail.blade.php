<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
<head>
    <meta name="viewport" content="width=device-width"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>Fliqmarine</title>
    <style>
        .response-height{
            height: 122px !important;;
        }
        @media only screen
        and (min-device-width : 320px)
        and (max-device-width : 720px){
            .response-height{
                  height: 180px !important;

              }
        }
    </style>
</head>

<body itemscope itemtype="http://schema.org/EmailMessage" style="font-family: 'Helvetica Neue',Helvetica,Arial,sans-serif; box-sizing: border-box; font-size: 14px; -webkit-font-smoothing: antialiased; -webkit-text-size-adjust: none; width: 100% !important; height: 100%; line-height: 1.6em;  margin-left: 7%;">

<pre style="font-family:Calibri;font-size:13px;white-space: pre-line !important;">{!! $content !!}</pre>

{{--<p><span>Manifest and Packing List</span><br><a href="{{ route('manifests.showPdf', [$id]) }}" download>--}}

{{--        <img src="{{ asset('images/pdf.png') }}"></a></p>--}}

{{--<p><span>Supplier</span><br><a href="{{ route('manifests.showSupplierDocs',$token) }}" download>--}}

{{--        <img src="{{ asset('images/pdf.png') }}"></a></p>--}}


<p><strong>Manifest and Packing List Documents</strong></p>
<p><a href="{{ route('manifests.showPdf', [$id]) }}">{{ route('manifests.showPdf', [$id]) }}</a></p>

<p><strong>Supplier Document</strong></p>

<p><a href="{{ route('manifests.showSupplierDocs',$token) }}">{{ route('manifests.showSupplierDocs',$token) }}</a></p>

@if(!empty($awb_doc))

    <p><a href="{{ $awb_doc }}">{{ $awb_doc }}</a></p>

@endif

<br>
</body>

</html>


