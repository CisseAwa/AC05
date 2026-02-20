package sn.ibrahimndiaye.l2gl.app;

import sn.ibrahimndiaye.l2gl.model.Etudiant;
import sn.ibrahimndiaye.l2gl.model.Module;
import sn.ibrahimndiaye.l2gl.model.Note;

public class Main { public static void main(String[] args) {
    Etudiant e1 = new Etudiant("MAT001", "Ibrahim Ndiaye");
    Module m1 = new Module("MATH101", "Mathématiques", 2.0);
    Note n1 = new Note(e1, m1, 15);
  System.out.println(e1);
  System.out.println(m1);
  System.out.println(n1);
  System.out.println("BILAN TD2: Etudiants créés: " + Etudiant.getCompteur() + " Dernière note: " + n1.getValeur() + "/20 Points (coeff): " + n1.points());
}
};

/*
public class Main {
    public static void main(String[] args) {
        Etudiant e1 = new Etudiant("MAT001", "Ibrahim Ndiaye");
        Etudiant e2 = new Etudiant("MAT002", "Khadijah Cissé");
        e1.afficher();
        e2.afficher();


        Module m1 = new Module("C001", "Java", 3.0);
        Module m2 = new Module("C002", "C++");
        m1.afficher();
        m2.afficher();

        Note n1 = new Note(e1, m1, 15);
        System.out.println("Points obtenus : " + n1.points());
        Note n2 = new Note(e2, m2, 25);
        System.out.println("Points obtenus : " + n2.points());
    }
}
*/



