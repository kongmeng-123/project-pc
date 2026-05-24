import 'package:firebase_auth/firebase_auth.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:flutter/material.dart';
import 'package:flutter_demo/model/profile.dart';
import 'package:flutter_demo/srceen/welcome.dart';
import 'package:fluttertoast/fluttertoast.dart';

import 'package:form_field_validator/form_field_validator.dart';
import 'package:flutter_demo/srceen/home.dart';

class LoingScreen extends StatefulWidget {
  const LoingScreen({super.key});

  @override
  State<LoingScreen> createState() => _LoingScreenState();
}

class _LoingScreenState extends State<LoingScreen> {
  final formKey = GlobalKey<FormState>();
  Profile profile = Profile();
  final Future<FirebaseApp> firebase = Firebase.initializeApp();
  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: firebase,
      builder: (context, snapshot) {
        // ✅ renamed to snapshot
        if (snapshot.hasError) {
          // ✅ renamed to snapshot
          return Scaffold(
            appBar: AppBar(title: Text("Error")),
            body: Center(
              child: Text("${snapshot.error}"),
            ), // ✅ renamed to snapshot
          );
        }
        if (snapshot.connectionState == ConnectionState.done) {
          return Scaffold(
            appBar: AppBar(title: Text("ເຂົ້າສູ່ລະບົບ")),
            body: Container(
              child: Form(
                key: formKey,
                child: Padding(
                  padding: const EdgeInsets.all(10.0),
                  child: SingleChildScrollView(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text("ອີເມວຂອງທ່ານ", style: TextStyle(fontSize: 20)),
                        TextFormField(
                          keyboardType: TextInputType.emailAddress,
                          onSaved: (String? email) {
                            profile.email = email ?? "";
                          },
                          validator: MultiValidator([
                            RequiredValidator(
                              errorText: "ກະລຸນາໃສ່ອີເມວຂອງທ່ານ",
                            ),
                            EmailValidator(errorText: "ຮູບແບບອີເມວບໍ່ຖືກຕ້ອງ"),
                          ]),
                        ),

                        SizedBox(height: 15),
                        Text(
                          "ລະຫັດຜ່ານຂອງທ່ານ",
                          style: TextStyle(fontSize: 20),
                        ),
                        TextFormField(
                          obscureText: true,
                          onSaved: (String? password) {
                            profile.password = password ?? "";
                          },
                          validator: RequiredValidator(
                            errorText: "ກະລູນາໃສ່ລະຫັດຜ່ານຂອງທ່ານ",
                          ),
                        ),

                        SizedBox(
                          width: double.infinity,
                          child: ElevatedButton(
                            onPressed: () async {
                              if (formKey.currentState!.validate()) {
                                formKey.currentState?.save();
                                try {
                                  await FirebaseAuth.instance
                                      .signInWithEmailAndPassword(
                                        email: profile.email,
                                        password: profile.password,
                                      )
                                      .then((value) {
                                        formKey.currentState?.reset();
                                        Navigator.pushReplacement(
                                          context,
                                          MaterialPageRoute(
                                            builder: (context) {
                                              return WelcomeScreen();
                                            },
                                          ),
                                        );
                                      });
                                  ;
                                } on FirebaseAuthException catch (e) {
                                  String message = "";
                                  print(e.code);
                                  // print(e.message);

                                  Fluttertoast.showToast(
                                    msg: e.message!,
                                    gravity: ToastGravity.CENTER,
                                  );
                                }
                              }
                            },
                            child: Text("ລົງຊື່ຜູ້ໃຊ້"),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ),
            ),
          );
        }
        return Scaffold(
          // ✅ always returns a widget
          body: Center(child: CircularProgressIndicator()),
        );
      },
    );
  }
}
