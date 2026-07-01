// Vulnerable class

class LogFile implements Serializable
{
   public String filename;
   public String filecontent;

  // Function called during deserialization

  private void readObject(ObjectInputStream in) throws IOException, ClassNotFoundException
  {
     System.out.println("readObject from LogFile");

     // Only restore the object's data fields. A deserialization callback must
     // never perform filesystem writes based on attacker-controlled fields
     // (CWE-502). The FileWriter side effect has been removed.
     in.defaultReadObject();
   }
}
