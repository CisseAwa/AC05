package sn.khadijahcisse.l2gl.app;

import sn.ibrahimndiaye.l2gl.model.Etudiant;
import sn.ibrahimndiaye.l2gl.model.Module;
import sn.ibrahimndiaye.l2gl.model.Note;

public class Main {
     public static void main(String[] args) {
        Etudiant e2 = new Etudiant("MAT002", "Khadijah Cissé");
        sn.ibrahimndiaye.l2gl.model.Module m2 = new Module("MATH102", "Java", 3.0);
        Note n1 = new Note(e2, m2, 20);
        System.out.println(e2);
        System.out.println(m2);
        System.out.println(n1);
        System.out.println("BILAN TD2: Etudiants créés: " + Etudiant.getCompteur() + " Dernière note: " + n1.getValeur() + "/20 Points (coeff): " + n1.points());
    }
    };

