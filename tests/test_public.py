import json,os,socket,subprocess,tempfile,time,unittest,urllib.request,urllib.error,sqlite3
from pathlib import Path
ROOT=Path(__file__).resolve().parents[1]
class PublicWorkflow(unittest.TestCase):
 def test_public_submission(self):
  with tempfile.TemporaryDirectory(prefix='karama-public-') as temp:
   with socket.socket() as s:s.bind(('127.0.0.1',0));port=s.getsockname()[1]
   base='http://127.0.0.1:'+str(port)
   server=subprocess.Popen(['php','-S','127.0.0.1:'+str(port),'-t',str(ROOT)],env=dict(os.environ,ALKARAMA_DATA_DIR=temp),stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL,creationflags=getattr(subprocess,'CREATE_NO_WINDOW',0))
   try:
    for _ in range(50):
     try:urllib.request.urlopen(base,timeout=1);break
     except OSError:time.sleep(.1)
    for page in ['index.html','class.html','services.html','preinscription.html']:
     self.assertEqual(urllib.request.urlopen(base+'/'+page).status,200)
    for page in ['admin/login.php','scripts/setup-admin.php']:
     with self.assertRaises(urllib.error.HTTPError) as e:urllib.request.urlopen(base+'/'+page)
     self.assertEqual(e.exception.code,404)
    payload={'kind':'registration','nomComplet':'Enfant fictif','dateNaissance':'2020-02-15','niveau':'1aep','parentNom':'Parent fictif','parentTel':'0600000000'}
    def send(data):return urllib.request.urlopen(urllib.request.Request(base+'/mail/submit.php',data=json.dumps(data).encode(),headers={'Content-Type':'application/json','X-School-Request':'local-form'}))
    response=send(payload);self.assertEqual(response.status,201);self.assertTrue(json.load(response)['reference'].startswith('AK-'))
    with self.assertRaises(urllib.error.HTTPError) as e:send(dict(payload,niveau='invalid'))
    self.assertEqual(e.exception.code,422)
    db=sqlite3.connect(Path(temp)/'requests.sqlite');self.assertEqual(db.execute('SELECT COUNT(*) FROM requests').fetchone()[0],1);db.close()
   finally:server.terminate();server.wait(timeout=5)
if __name__=='__main__':unittest.main(verbosity=2)
