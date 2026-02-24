// Import the functions you need from the SDKs you need
import { initializeApp } from "firebase/app";
import { getAnalytics } from "firebase/analytics";
import { getAuth, GoogleAuthProvider, signInWithPopup, signOut, sendEmailVerification } from "firebase/auth";
import { getFirestore, doc, setDoc } from "firebase/firestore";

// Your web app's Firebase configuration
const firebaseConfig = {
  apiKey: "AIzaSyBbgMC6cOJAuuv56N6VPMONo0AXuay4RII",
  authDomain: "trimexarchive.firebaseapp.com",
  projectId: "trimexarchive",
  storageBucket: "trimexarchive.firebasestorage.app",
  messagingSenderId: "29158122576",
  appId: "1:29158122576:web:59f5cc29b8e585c7fbdd55",
  measurementId: "G-N2TNNDS9QS"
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
