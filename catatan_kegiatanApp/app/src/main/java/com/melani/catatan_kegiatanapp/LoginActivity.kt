package com.melani.catatan_kegiatanapp

import android.os.Bundle
import android.util.Log
import androidx.appcompat.app.AppCompatActivity

class LoginActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        Log.d("DEBUG_LOGIN", "LoginActivity ONCREATE DIPANGGIL")

        setContentView(R.layout.activity_login)
    }
}
