<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR code verification status </title>
</head>
<body>
    
    <h1> 
        @if($message == 'QR code not Exist. Please check the guest details.')           
            <span style="color:#FF0000;">{{ $message }}</span>
            
        @elseif($message == 'QR code verified Sucessfully.')           
            <span style="color:#157b1c;">{{ $message }}</span>
         
        @elseif($message == 'QR Code already verified.')
        
            <span style="color:#FF0000;">{{ $message }}</span>

        @elseif($message == 'Administrator Login not verified. Please check the guest details.')
           
            <span style="color:#FF0000;">{{ $message }}</span>    
        @else
            
            <span style="color:#157b1c;">You are {{ $message }}</span>
        @endif
    </h1>
    @if(isset($fullName) && $fullName!='')
    <p><strong>Name:</strong>&nbsp;{{$fullName}}</p>
    @endif
    
    @if(isset($email) && $email!='')
    <p><strong>Email:</strong> &nbsp;{{$email}}</p>
    @endif
    
    @if(isset($category_name) && $category_name!='')
    <p><strong>Category Name:</strong>&nbsp;{{$category_name}}</p>
    @endif
    
    @if(isset($facility) && $facility!='')
    <p><strong>Available facilities are:</strong></p>

    <ul>
    @foreach($facility as $ff)
         @foreach($ff as $f1)
           <li> {{$f1}}</li>
         @endforeach
    @endforeach
    </ul>
    @endif
    
	
</body>
</html>