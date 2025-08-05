<?php 
namespace App\Libraries;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

class S3
{
    protected $s3;
    protected $bucket;
    function __construct()
    {
        $this->bucket = getenv('S3_STORE');
        $this->s3 = new S3Client([
            'version' => 'latest',
            'region' => getenv('S3_STORE_REGION')            
        ]);
    } 

    function uploadFile($fileName,$temp_file_location)
    {
        try {
            $result = $this->s3->putObject([
                'Bucket' 		=> 	$this->bucket,
                'Key'    		=> 	$fileName,
                'SourceFile' 	=> 	$temp_file_location			
            ]);
        } 
        catch (\Exception $e) {
            echo "uploadFile " . $e->getMessage();
        }
        
		return $result;
    }
    
    /**
     * getFileURL
     * Get a presigned url from S3 and return
     * @param  mixed $fileKey
     * @return void
     */
    function getFileURL($fileKey)
    {
        try {
            $cmd = $this->s3->getCommand('GetObject', [
                'Bucket' => $this->bucket,
                'Key' => $fileKey
            ]);
    
            $request = $this->s3->createPresignedRequest($cmd, '+20 minutes');
            // Get the actual presigned-url
            $presignedUrl = (string)$request->getUri();
            $response =[
                'preSignedUrl'=>$presignedUrl
            ];
        } 
        catch (\Exception $e) {
            //echo "uploadFile " . $e->getMessage();
            $response =[
                'error' => $e->getMessage()
            ];
        }

       return $response;
   }
   
   /**
    * getFile
    * Get file object from Amazon S3 and return
    * @param  mixed $fileKey
    * @return void
    */
   function getFile($fileKey){
    $result = $this->s3->getObject([
        'Bucket' => $this->bucket,
        'Key'    => $fileKey
    ]);
    
    return $result;
   }

   function doesBucketExist($bucketName)
   {
        return $s3->doesBucketExist($bucketName) ? true : false;
   }

   function createBucket($bucketName)
   {
        $s3->createBucket(array(
            'Bucket' => $s3rootbucket
        ));
        return true;
   }
   
   /**
    * deleteFile
    * accept base64 key value and delete from s3 bucket.
    * create a copy of the file with deleted prefix if requested
    * @param  mixed $fileKey
    * @param  mixed $createcopy
    * @return void
    */
   function deleteFile($fileKey,$createcopy = 0){

        return true;
        
        // try
        // {
        //     if($createcopy==1)
        //     {
        //         // 1. copy with prefix of __deleted__ and then delete original file.
        //         $deletedName = pathinfo($fileKey)['dirname'] . '/__deleted__' . pathinfo($fileKey)['basename'];
        //         $this->s3->copyObject([
        //             'Bucket'     => $this->bucket,
        //             'Key'        => $deletedName,
        //             'CopySource' => "{$this->bucket}/{$fileKey}",
        //         ]);

        //     }
            
        //     $result = $this->s3->deleteObject([
        //         'Bucket' => $this->bucket,
        //         'Key'    => $fileKey
        //     ]);

        //     if ($result['DeleteMarker'])
        //     {
        //         $response =[
        //             'status' => 1,
        //             'message'=> "File deleted"
        //         ];
        //         //echo $keyname . ' was deleted or does not exist.' . PHP_EOL;
        //     } else 
        //     {
        //         $response =[
        //             'status' => 0,
        //             'message'=> "File could not be deleted"
        //         ];
        //         //exit('Error: ' . $keyname . ' was not deleted.' . PHP_EOL);
        //     }
        // }
        // catch (S3Exception $e) {
        //     //exit('Error: ' . $e->getAwsErrorMessage() . PHP_EOL);
        //     $response =[
        //         'status' => 0,
        //         'message'=>  $e->getAwsErrorMessage()
        //     ];
        // }

        // // 2. Check to see if the object was deleted.

        // try
        // {
        //     echo 'Checking to see if ' . $keyname . ' still exists...' . PHP_EOL;

        //     $result = $s3->getObject([
        //         'Bucket' => $bucket,

        //         'Key'    => $keyname
        //     ]);

        //     echo 'Error: ' . $keyname . ' still exists.';
        // }
        // catch (S3Exception $e) {
        //     exit($e->getAwsErrorMessage());
        // } 
   }
}