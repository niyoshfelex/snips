//https://github.com/hardik05/Damn_Vulnerable_C_Program/blob/master/imgRead.c

#include<stdio.h>
#include<stdlib.h>
#include<string.h>

struct Image
{
	char header[4];
	int width;
	int height;
	char data[10];
};

int ProcessImage(char* filename){

	FILE *fp;
	char ch;
	struct Image img;

	fp = fopen(filename,"r"); 

	if(fp == NULL)
	{
		printf("\nCan't open file or file doesn't exist.");
		exit(0);
	}

	printf("\n\tHeader\twidth\theight\tdata\t\r\n");

	/* Sane upper bound on image dimensions to prevent arithmetic overflow. */
	const int MAX_DIM = 100000;

	while(fread(&img,sizeof(img),1,fp)>0){
		printf("\n\t%.4s\t%d\t%d\t%.10s\r\n",img.header,img.width,img.height,img.data);

		/* Validate dimensions: no negatives, no zero height (div-by-zero),
		   and bound them so subsequent arithmetic cannot overflow. */
		if (img.width < 0 || img.height <= 0 ||
		    img.width > MAX_DIM || img.height > MAX_DIM) {
			fprintf(stderr, "Invalid image dimensions.\n");
			break;
		}

		/* size1 = width + height, computed in size_t; inputs are bounded
		   above so no wraparound is possible. */
		size_t size1 = (size_t)img.width + (size_t)img.height;
		char* buff1 = (char*)malloc(size1);
		if (buff1 == NULL) {
			fprintf(stderr, "Allocation failed.\n");
			break;
		}
		/* Only copy what fits in buff1. */
		{
			size_t n = sizeof(img.data) < size1 ? sizeof(img.data) : size1;
			memcpy(buff1, img.data, n);
		}
		if (size1 == 123456) {
			buff1[0] = 'a';
		}
		free(buff1); /* freed exactly once, no use afterwards */

		/* size2 = width - height + 100; guarded to stay non-negative. */
		long size2_signed = (long)img.width - (long)img.height + 100;
		if (size2_signed < (long)sizeof(img.data)) {
			size2_signed = (long)sizeof(img.data);
		}
		size_t size2 = (size_t)size2_signed;
		char* buff2 = (char*)malloc(size2);
		if (buff2 == NULL) {
			fprintf(stderr, "Allocation failed.\n");
			break;
		}
		memcpy(buff2, img.data, sizeof(img.data));

		int size3 = img.width / img.height; /* height != 0, checked above */

		char buff3[10];
		/* buff4 must be large enough for the data we copy into it. */
		size_t size4 = (size_t)size3 > sizeof(img.data) ? (size_t)size3 : sizeof(img.data);
		char* buff4 = (char*)malloc(size4);
		if (buff4 == NULL) {
			fprintf(stderr, "Allocation failed.\n");
			free(buff2);
			break;
		}
		memcpy(buff4, img.data, sizeof(img.data));

		/* Access buff3/buff4 only within their bounds. */
		if (size3 >= 0 && (size_t)size3 < sizeof(buff3)) {
			buff3[size3] = 'c';
		}
		if (size4 > 0) {
			buff4[size4 - 1] = 'c';
		}

		free(buff4); /* freed exactly once */
		free(buff2);
	}
	fclose(fp);
	return 0;
}

int main(int argc,char **argv)
{
	ProcessImage(argv[1]);
}
