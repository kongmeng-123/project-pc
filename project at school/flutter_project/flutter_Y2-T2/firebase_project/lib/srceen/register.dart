import 'package:firebase_auth/firebase_auth.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:flutter/material.dart';
import 'package:flutter_demo/model/profile.dart';
import 'package:flutter_demo/srceen/home.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:form_field_validator/form_field_validator.dart';

class RegisterScreen extends StatefulWidget {
  const RegisterScreen({super.key});

  @override
  State<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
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
            appBar: AppBar(title: Text("ສ້າງບັນຊີຜູ້ໃຊ້")),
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
                                      .createUserWithEmailAndPassword(
                                        email: profile.email,
                                        password: profile.password,
                                      );
                                  Fluttertoast.showToast(
                                    msg: "ສ້າງບັນຊີສຳເລັດແລ້ວ😁",
                                    gravity: ToastGravity.TOP,
                                  ).then((value) {
                                    formKey.currentState?.reset();

                                    Navigator.pushReplacement(
                                      context,
                                      MaterialPageRoute(
                                      builder: (context) => HomeScreen(),
                                      ),
                                    );
                                  });
                                } on FirebaseAuthException catch (e) {
                                  String message = "";
                                  print(e.code);
                                  // print(e.message);
                                  if (e.code == 'email-already-in-use') {
                                    message =
                                        "ອີເມວນີ້ມີຢູ່ໃນລະບົບແລ້ວກະລຸນາໃສ່ອີເມວອື່ນ";
                                  } else if (e.code == "weak-password") {
                                    message =
                                        "ລະຫັດຜ່ານຕ້ອງມີຄວາມຍາວຢ່າງຫນ້ອຍ6ຕົວຄັດໄປ";
                                  } else {
                                    e.message;
                                  }
                                  Fluttertoast.showToast(
                                    msg: e.message!,
                                    gravity: ToastGravity.CENTER,
                                  );
                                }
                              }
                            },
                            child: Text("ລົງທະບຽນ"),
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
