import 'package:flutter/material.dart';

void showMyModalButtonSheet(BuildContext context){
  showModalBottomSheet(
    context: context, 
    builder: (_){
      return Container(
        width: MediaQuery.of(context).size.width*0.7,
        height: MediaQuery.of(context).size.height*0.3,
        decoration:BoxDecoration(
          borderRadius: BorderRadius.only(
            topLeft: Radius.circular(20),
            topRight: Radius.circular(20),
          )
        ),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            SizedBox(height: 20,),
            Container(
              width: 50,
              height: 5,
              color: Colors.blue.shade500,
            ),
            SizedBox(height: 20,),
            Text("choice obtions",
            style: TextStyle(
              fontFamily: "noto sans lao",
              fontWeight: FontWeight.bold,
              fontSize: 22,
              color: Colors.green.shade800,

            ),
            ),
            SizedBox(height: 20,),
            Divider(
              color: Colors.green.shade700,
              thickness: 2,
              indent: 30,
              endIndent: 30,
            ),
            ListTile(
              leading: Icon(Icons.groups_3,
              color: Colors.amber.shade900,
              size: 25,),
              title: Text("recommend place",
              style: TextStyle(
                color: Colors.blue,
                fontFamily: "noto sans lao",
                fontSize: 20,
                fontWeight: FontWeight.bold
              ),),
            )
            
          ],
        ),
      );
    }
    );
}