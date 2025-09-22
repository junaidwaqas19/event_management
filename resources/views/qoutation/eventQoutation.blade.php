/*
function multiRoute(routename,eventshfit,eventHall,eventdate){
  var url=routename;
  url = url.replace('eventshift', eventshift);
  url = url.replace('eventHall', eventHall);
  url = url.replace('eventdate', eventdate);
    console.log(url);
    return url; 
}*/

/*
function getHallInfo(eventshift,eventHall,eventdate){
       //var routename="{{ route('getHallInfo','"+eventshift+"','"+eventHall+"','"+eventdate+"') }}" ;
       console.log(routename);
     $.ajax({
          
          url:routename,
          method:'get',
          dataType:'json',
          success:function(result){
            if(result.error){
                   $('.alert-error-event').show();
                   $('.alert-danger').append('<strong><li>'+result.error+'</li></strong>');
                       
               } 
          },

      });
}
/*
function getOutDoorInfo(eventshift,eventType,eventdate){
  var routename="{{ route('getOutDoorInfo','eventshift','eventtype','eventdate') }}" ;
  $.ajax({
          url:multiRoute(routename,eventshift,eventType,eventdate),
          method:'get',
          dataType:'json',
          success:function(result){
            if(result.error){
                   $('.alert-error-event').show();
                   $('.alert-danger').append('<strong><li>'+result.error+'</li></strong>');
                       
               } 
          },

      });
}*/

/*  if($('#event-hall').val()){
  /*              getHallInfo($('#eventshift').val(),$('#event-hall').val(),$('#eventdate').val());
                }
                if($('#eventType'),val()=='Out Door'){
  
                }    */
  