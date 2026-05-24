import 'package:flutter/material.dart'; 
 
void main() => runApp(new MyFluter()); 
 
class MyFluter extends StatelessWidget { 
  @override 
  Widget build(BuildContext context) { 
    return MaterialApp( 
        debugShowCheckedModeBanner: false, 
        title: "My Flulter App", 
        home: Scaffold( 
            appBar: AppBar( 
              title: Text("ແອບທຳອິດຂອງຂ້ອຍ"), 
              backgroundColor: Colors.red, 
            ), 
            body:Lab9())); 
  } 
} 
 

 
class Lab9 extends StatelessWidget { 
  @override 
  Widget build(BuildContext context) { 
    return Scaffold( 
      appBar: AppBar(
        backgroundColor:Colors.red,
        
        
        title: Text('ສະແດງ Alert Dialog')), 
      body: Center( 
        child: ElevatedButton( 
          onPressed: () { 
            showDialog( 

              context: context, 
              builder: (BuildContext context) { 
                return AlertDialog( 
                  title: Text('ການແຈ້ງເຕືອນ'), 
                  content: Text( 
                      'ນີ້ແມ່ນ Alert ໂຕ້ຕອບແຈ້ງເຕືອນແບບພື້ນຖານໃນ Flutter.'), 
                  actions: [ 
                    TextButton( 
                      onPressed: () => Navigator.of(context).pop(), 
                      child: Text('ຕົກລົງ'), 
                    ), 
                  ], 
                ); 
              }, 
            ); 
          }, 
          child: Text('ສະແດງ Alert Dialog'), 
        ), 
      ), 
    ); 
  } 
} 