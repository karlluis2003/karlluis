// Import the functions you need from the SDKs you need
import { initializeApp } from "firebase/app";
import { getAnalytics } from "firebase/analytics";
import { getAuth, GoogleAuthProvider, signInWithPopup, signOut, sendEmailVerification } from "firebase/auth";
import { getFirestore, doc, setDoc } from "firebase/firestore";

// Your web app's Firebase configuration
const firebaseConfig = {
  apiKey: "AIzaSyCtoYNpTVD6-fyyh_PvPzHOv0Q8TGjXyu8",
  authDomain: "trimex-archive.firebaseapp.com",
  projectId: "trimex-archive",
  storageBucket: "trimex-archive.firebasestorage.app",
  messagingSenderId: "616488088388",
  appId: "1:616488088388:web:ff4773cf2520e5d8769d11",
  measurementId: "G-5L2WR7XHD4"
};


// Initialize Firebase
const app = initializeApp(firebaseConfig);
const analytics = getAnalytics(app);

// Initialize Firebase Authentication and get a reference to the service
const auth = getAuth(app);

// Initialize Cloud Firestore and get a reference to the service
const db = getFirestore(app);

// Google Auth Provider
const provider = new GoogleAuthProvider();

// Make functions globally available for the auth script
window.firebaseAuth = auth;
window.firebaseProvider = provider;
window.firebaseSignInWithPopup = signInWithPopup;
window.firebaseSignOut = signOut;
window.firebaseSendEmailVerification = sendEmailVerification;
window.firebaseDb = db;
window.firebaseDoc = doc;
window.firebaseSetDoc = setDoc;
