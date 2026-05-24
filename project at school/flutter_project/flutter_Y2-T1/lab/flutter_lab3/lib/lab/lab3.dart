import 'package:flutter/material.dart';

class Lab3 extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      
        body: Container( 
          padding: EdgeInsets.all(20), 
          child: Column( 
            crossAxisAlignment: CrossAxisAlignment.start, 
            children: [ 
              Text( 

 
                'ລາຍການສິນຄ້າ', 
                style: TextStyle( 
                  fontSize: 24, 
                  fontWeight: FontWeight.bold, 
                ), 
              ), 
              SizedBox(height: 20), 
              Row( 
                mainAxisAlignment: MainAxisAlignment.spaceBetween, 
                children: [ 
                  Column( 
                    crossAxisAlignment: CrossAxisAlignment.start, 
                    children: [ 
                      Text( 
                        'ສິນຄ້າ A', 
                        style: TextStyle( 
                          fontSize: 20, 
                          fontWeight: FontWeight.bold, 
                        ), 
                      ), 
                      Text( 
                        'ລາຄາ 10.000 ກີບ', 
                        style: TextStyle( 
                          fontSize: 16, 
                          color: Colors.grey[600], 
                        ), 
                      ), 
                    ], 
                  ), 
                  Container( 
                    width: 100, 
                    height: 40, 
                    decoration: BoxDecoration( 
                      color: Colors.blue, 
                      borderRadius: BorderRadius.circular(10), 
                    ), 
                    child: Center( 
                      child: Text( 

 
                        'ເພີ່ມສິນຄ້າ', 
                        style: TextStyle( 
                          color: Colors.white, 
                          fontWeight: FontWeight.bold, 
                        ), 
                      ), 
                    ), 
                  ), 
                ], 
              ), 
              SizedBox(height: 10), 
              Row( 
                mainAxisAlignment: MainAxisAlignment.spaceBetween, 
                children: [ 
                  Column( 
                    crossAxisAlignment: CrossAxisAlignment.start, 
                    children: [ 
                      Text( 
                        'ສິນຄ້າ B', 
                        style: TextStyle( 
                          fontSize: 20, 
                          fontWeight: FontWeight.bold, 
                        ), 
                      ), 
                      Text( 
                        'ລາຄາ 20.000 ກີບ', 
                        style: TextStyle( 
                          fontSize: 16, 
                          color: Colors.grey[600], 
                        ), 
                      ), 
                    ], 
                  ), 
                  Container( 
                    width: 100, 
                    height: 40, 
                    decoration: BoxDecoration( 
                      color: Colors.blue, 

 
                      borderRadius: BorderRadius.circular(10), 
                    ), 
                    child: Center( 
                      child: Text( 
                        'ເພີ່ມສິນຄ້າ', 
                        style: TextStyle( 
                          color: Colors.white, 
                          fontWeight: FontWeight.bold, 
                        ), 
                      ), 
                    ), 
                  ), 
                ], 
              ), 
            ], 
          ), 
        ), 
      );  
  }
}